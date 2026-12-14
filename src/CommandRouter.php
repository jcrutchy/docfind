<?php
declare(strict_types=1);
namespace DocFind;

final class CommandRouter {
 public function run(array $argv): int {
  $command=$argv[1] ?? 'help';
  return match($command){
   'index'=>(new IndexCommand())->execute($argv),
   'search'=>(new SearchCommand())->execute($argv),
   default=>(new HelpCommand())->execute($argv),
  };
 }
}
