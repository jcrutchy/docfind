<?php
declare(strict_types=1);
namespace DocFind;

final class HelpCommand {
 public function execute(array $argv): int {
  ConsoleFormatter::heading('Document Search Indexer');
  ConsoleFormatter::line('Usage:');
  ConsoleFormatter::line('');
  ConsoleFormatter::line('  index <directory>');
  ConsoleFormatter::line('  search <query>');
  ConsoleFormatter::line('  help');
  return 0;
 }
}
