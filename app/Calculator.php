<?php

namespace App;

/**
 * Class Calculator.
 */
class Calculator
{
  public function add(int $a, int $b): int
  {
    return $a + $b;
  }

  /**
   * @codeCoverageIgnore
   */
  public function zero(): int {
    return 0;
  }
}
