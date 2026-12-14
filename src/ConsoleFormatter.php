<?php
declare(strict_types=1);
namespace DocFind;

final class ConsoleFormatter {
 public static function heading(string $text): void { echo PHP_EOL.$text.PHP_EOL.str_repeat('=',strlen($text)).PHP_EOL.PHP_EOL; }
 public static function line(string $text): void { echo $text.PHP_EOL; }
 public static function separator(): void { echo str_repeat('-',60).PHP_EOL; }
}
