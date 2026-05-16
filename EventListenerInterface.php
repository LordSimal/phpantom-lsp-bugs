<?php
declare(strict_types=1);

namespace Test;

interface EventListenerInterface
{
  public function implementedEvents(): array;
}