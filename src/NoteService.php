<?php
declare(strict_types=1);
require_once __DIR__.'/JsonStorage.php';
final class NoteService
{
    private function textLength(string $value): int { $count=preg_match_all('/./us',$value); return $count===false?strlen($value):$count; }
    public function __construct(private JsonStorage $storage) {}
    public function all(): array { return $this->storage->load(); }
    public function add(string $title): void
    {
        $title=trim($title);
        if($title==='') throw new InvalidArgumentException('Введите текст заметки.');
        if($this->textLength($title)>160) throw new InvalidArgumentException('Заметка не должна превышать 160 символов.');
        $notes=$this->storage->load();
        $ids=array_map(static fn(array $note):int=>(int)($note['id']??0),$notes);
        $notes[]=['id'=>($ids===[]?0:max($ids))+1,'title'=>$title,'done'=>false];
        $this->storage->save($notes);
    }
    public function toggle(int $id): void
    {
        $notes=$this->storage->load(); $found=false;
        foreach($notes as &$note) if((int)($note['id']??0)===$id){$note['done']=!($note['done']??false);$found=true;break;}
        unset($note);
        if(!$found) throw new OutOfBoundsException('Заметка не найдена.');
        $this->storage->save($notes);
    }
    public function delete(int $id): void
    {
        $notes=$this->storage->load();
        $filtered=array_values(array_filter($notes,static fn(array $note):bool=>(int)($note['id']??0)!==$id));
        if(count($filtered)===count($notes)) throw new OutOfBoundsException('Заметка не найдена.');
        $this->storage->save($filtered);
    }
}
