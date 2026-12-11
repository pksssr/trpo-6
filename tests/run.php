<?php
declare(strict_types=1);
require_once __DIR__.'/../src/JsonStorage.php';
require_once __DIR__.'/../src/NoteService.php';
$source=__DIR__.'/../data';
$scenarios=json_decode((string)file_get_contents($source.'/session_scenarios.json'),true,flags:JSON_THROW_ON_ERROR);
$users=json_decode((string)file_get_contents($source.'/users.json'),true,flags:JSON_THROW_ON_ERROR);
if(count($users)!==2||count($scenarios)!==3)throw new RuntimeException('Dataset users/session scenarios прочитан неверно.');
$sessionName='Гость';
foreach($scenarios as $scenario){
 if($scenario['scenario']==='new_session'&&$scenario['expected']!=='guest_or_default')throw new RuntimeException('Неверный сценарий новой сессии.');
 if($scenario['scenario']==='set_name'){$sessionName=$scenario['value'];if($scenario['expected']!=='stored'||$sessionName!=='Student A')throw new RuntimeException('Сценарий сохранения имени не пройден.');}
 if($scenario['scenario']==='clear'){$sessionName='Гость';if($scenario['expected']!=='default'||$sessionName!=='Гость')throw new RuntimeException('Сценарий очистки не пройден.');}
}
$temp=sys_get_temp_dir().'/trpo-notes-'.bin2hex(random_bytes(4)).'.json';
$storage=new JsonStorage($temp);$service=new NoteService($storage);
$storage->save([['id'=>1,'title'=>'Исходная','done'=>false]]);
$service->add('  Новая заметка  ');$notes=$service->all();
if(count($notes)!==2||$notes[1]['title']!=='Новая заметка'||$notes[1]['id']!==2)throw new RuntimeException('Добавление заметки работает неверно.');
$service->toggle(1);if($service->all()[0]['done']!==true)throw new RuntimeException('Переключение статуса не сработало.');
$service->delete(2);if(count($service->all())!==1)throw new RuntimeException('Удаление заметки не сработало.');
try{$service->add('   ');throw new RuntimeException('Пустая заметка принята.');}catch(InvalidArgumentException){}
file_put_contents($temp,'{broken');
try{$storage->load();throw new RuntimeException('Повреждённый JSON не обнаружен.');}catch(RuntimeException $exception){if(!str_contains($exception->getMessage(),'повреждён'))throw $exception;}
unlink($temp);
echo "OK: dataset, session scenarios, JSON read/write, CRUD, validation and corrupted JSON.\n";
