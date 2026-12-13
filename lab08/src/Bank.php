<?php
// Pénzátutalás tranzakcióval - MEGOLDÁS

/** Üzleti szabály megsértése (pl. kevés az egyenleg). Az üzenete megjeleníthető a felhasználónak. */
class BankException extends RuntimeException
{
}

class Bank
{
    public function __construct(private PDO $pdo)
    {
    }

    /**
     * Átutalja az $amount összeget a $fromId azonosítójú felhasználótól a $toUsername nevű felhasználónak.
     * Vagy az összes lépés végrehajtódik, vagy egyik sem (tranzakció).
     *
     * @throws BankException ha az átutalás szabálytalan
     */
    public function transfer(int $fromId, string $toUsername, int $amount): void
    {
        if ($amount <= 0) {
            throw new BankException('Az összeg legyen pozitív egész szám.');
        }

        $this->pdo->beginTransaction();

        try {
            // 1. A címzett megkeresése
            $stmt = $this->pdo->prepare('SELECT id FROM accounts WHERE username = :u');
            $stmt->execute([':u' => $toUsername]);
            $toId = $stmt->fetchColumn();

            if ($toId === false) {
                throw new BankException('Nincs ilyen felhasználó.');
            }
            $toId = (int) $toId;

            if ($toId === $fromId) {
                throw new BankException('Magadnak nem utalhatsz.');
            }

            // 2. Mindkét sor zárolása (FOR UPDATE), azonosító szerinti sorrendben (holtpont ellen).
            //    Az egyenleget a zárolás UTÁN olvassuk, így két egyidejű utalás sem léphet túl rajta.
            $stmt = $this->pdo->prepare(
                'SELECT id, balance FROM accounts WHERE id IN (?, ?) ORDER BY id FOR UPDATE'
            );
            $stmt->execute([$fromId, $toId]);
            $balances = array_column($stmt->fetchAll(), 'balance', 'id');

            if ($balances[$fromId] < $amount) {
                throw new BankException('Nincs elég fedezet az egyenlegen.');
            }

            // 3. Levonás, jóváírás, naplózás
            $stmt = $this->pdo->prepare('UPDATE accounts SET balance = balance - :a WHERE id = :id');
            $stmt->execute([':a' => $amount, ':id' => $fromId]);

            $stmt = $this->pdo->prepare('UPDATE accounts SET balance = balance + :a WHERE id = :id');
            $stmt->execute([':a' => $amount, ':id' => $toId]);

            $stmt = $this->pdo->prepare(
                'INSERT INTO transactions (sender_id, receiver_id, amount) VALUES (:s, :r, :a)'
            );
            $stmt->execute([':s' => $fromId, ':r' => $toId, ':a' => $amount]);

            $this->pdo->commit();
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();       // bármi hiba: minden lépés visszavonva
            }
            throw $e;
        }
    }
}
