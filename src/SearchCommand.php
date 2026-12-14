<?php
declare(strict_types=1);
namespace DocFind;

final class SearchCommand {
 public function execute(array $argv): int {
  $query=$argv[2] ?? null;
  if($query===null){ ConsoleFormatter::line('Search query missing.'); return 1; }
  ConsoleFormatter::heading('Search Results');
  ConsoleFormatter::line('Query: '.$query);
  ConsoleFormatter::line('');
  ConsoleFormatter::line('No results found.');
  return 0;
 }
}
