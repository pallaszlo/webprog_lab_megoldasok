<?php

interface Comparable {
    public function compareTo(Comparable $other): int;
}
