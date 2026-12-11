<?php
declare(strict_types=1);
session_start();
require_once __DIR__.'/../src/helpers.php';
require_once __DIR__.'/../src/NoteService.php';
$storage=new JsonStorage(__DIR__.'/../data/notes.json');
$service=new NoteService($storage);
$_SESSION['display_name']??='Гость';
try {
    if($_SERVER['REQUEST_METHOD']==='POST'){
        $action=(string)($_POST['action']??'');
        if($action==='add_note'){$service->add((string)($_POST['title']??''));$_SESSION['flash']='Заметка добавлена.';redirect('/');}
        if($action==='toggle_note'){$service->toggle((int)($_POST['id']??0));$_SESSION['flash']='Статус заметки обновлён.';redirect('/');}
        if($action==='delete_note'){$service->delete((int)($_POST['id']??0));$_SESSION['flash']='Заметка удалена.';redirect('/');}
        if($action==='set_name'){$name=trim((string)($_POST['display_name']??''));if($name===''||textLength($name)>60)throw new InvalidArgumentException('Имя должно содержать от 1 до 60 символов.');$_SESSION['display_name']=$name;$_SESSION['flash']='Имя сохранено в сессии.';redirect('/');}
        if($action==='clear_name'){$_SESSION['display_name']='Гость';$_SESSION['flash']='Имя сброшено.';redirect('/');}
        throw new InvalidArgumentException('Неизвестное действие формы.');
    }
    $page=(string)($_GET['page']??'notes');
    if(!in_array($page,['notes','about'],true)){http_response_code(404);render('404');exit;}
    $notes=$service->all();
    $users=json_decode((string)file_get_contents(__DIR__.'/../data/users.json'),true,flags:JSON_THROW_ON_ERROR);
    $scenarios=json_decode((string)file_get_contents(__DIR__.'/../data/session_scenarios.json'),true,flags:JSON_THROW_ON_ERROR);
    $flash=(string)($_SESSION['flash']??'');unset($_SESSION['flash']);
    render($page==='about'?'about':'list',compact('notes','users','scenarios','flash','page'));
}catch(InvalidArgumentException|OutOfBoundsException $exception){
    $notes=$service->all();$users=[];$scenarios=[];$flash='';$errors=[$exception->getMessage()];
    render('list',compact('notes','users','scenarios','flash','errors'));
}catch(RuntimeException|JsonException $exception){
    http_response_code(500);$message=$exception->getMessage();render('error',compact('message'));
}
