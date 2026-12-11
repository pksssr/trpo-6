<?php
declare(strict_types=1);
function textLength(string $value): int { $count=preg_match_all('/./us',$value); return $count===false?strlen($value):$count; }
function e(string|int|float|null $value): string { return htmlspecialchars((string)$value,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'); }
function render(string $template,array $data=[]): void
{
    $path=__DIR__.'/../templates/'.$template.'.php';
    if(!is_file($path)) throw new RuntimeException('Шаблон не найден.');
    extract($data,EXTR_SKIP);
    require $path;
}
function redirect(string $path='/'): never { header('Location: '.$path,true,303); exit; }
