<?php
declare(strict_types=1);
final class JsonStorage
{
    public function __construct(private string $path) {}
    public function load(): array
    {
        if(!is_file($this->path)) return [];
        $raw=file_get_contents($this->path);
        if($raw===false) throw new RuntimeException('Не удалось прочитать JSON-файл.');
        try { $data=json_decode($raw,true,flags:JSON_THROW_ON_ERROR); }
        catch(JsonException $exception) { throw new RuntimeException('Файл с данными повреждён: '.$exception->getMessage(),0,$exception); }
        if(!is_array($data)) throw new RuntimeException('Ожидался JSON-массив записей.');
        return $data;
    }
    public function save(array $data): void
    {
        $json=json_encode(array_values($data),JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR).PHP_EOL;
        $directory=dirname($this->path);
        if(!is_dir($directory)||!is_writable($directory)) throw new RuntimeException('Каталог для сохранения недоступен.');
        if(file_put_contents($this->path,$json,LOCK_EX)===false) throw new RuntimeException('Не удалось сохранить данные.');
    }
}
