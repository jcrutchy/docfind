<?php
declare(strict_types=1);

function get_config()
{
  $config=[];
  $config['database']=DOCFIND_ROOT.'/db/search.db';
  return $config;
}