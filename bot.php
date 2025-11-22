<?php

ini_set('display_errors', true);

#================================================

define('API_KEY', '8566344588:AAEIhndn4S3e-6Zg9o2bqP4mSPLeREUH2Mk');
define('SECRET_CHANNEL', '@+2sVnFtI4_uxhN2Yy');
define('RECOMMEND_CHANNEL', '@diary_nps');

$idbot = 8566344588;
$owners = array(6562058089); // O'zingizning ID'ingizni qo'ying
$bot_username = 'xpzumer_bot';

define('DB_HOST', 'localhost');
define('DB_USER', 'kinorix');
define('DB_PASS', 'Kinorix');
define('DB_NAME', 'x_u_15359_kinorix');

$connect = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
mysqli_set_charset($connect, 'utf8mb4');

function bot($method, $datas = []){
    $url = "https://api.telegram.org/bot". API_KEY ."/". $method;
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $datas);
    $res = curl_exec($ch);
    if(curl_error($ch)) {
        error_log(curl_error($ch));
        return false;
    }
    else return json_decode($res);
}

#================================================

function sendMessage($id, $text, $key = null){
    return bot('sendMessage',[
        'chat_id'=>$id,
        'text'=>$text,
        'parse_mode'=>'html',
        'disable_web_page_preview'=>true,
        'reply_markup'=>$key
    ]);
}

function editMessageText($cid, $mid, $text, $key = null){
    return bot('editMessageText',[
        'chat_id'=>$cid,
        'message_id'=>$mid,
        'text'=>$text,
        'parse_mode'=>'html',
        'disable_web_page_preview'=>true,
        'reply_markup'=>$key
    ]);
}

function sendVideo($cid, $f_id, $text, $key = null){
    return bot('sendVideo',[
        'chat_id'=>$cid,
        'video'=>$f_id,
        'caption'=>$text,
        'parse_mode'=>'html',
        'reply_markup'=>$key
    ]);
}

function sendPhoto($cid, $f_id, $text, $key = null){
    return bot('sendPhoto',[
        'chat_id'=>$cid,
        'photo'=>$f_id,
        'caption'=>$text,
        'parse_mode'=>'html',
        'reply_markup'=>$key
    ]);
}

function sendDocument($cid, $f_id, $text, $key = null){
    return bot('sendDocument',[
        'chat_id'=>$cid,
        'document'=>$f_id,
        'caption'=>$text,
        'parse_mode'=>'html',
        'reply_markup'=>$key
    ]);
}

function copyMessage($id, $from_chat_id, $message_id){
    return bot('copyMessage',[
        'chat_id'=>$id,
        'from_chat_id'=>$from_chat_id,
        'message_id'=>$message_id
    ]);
}

function deleteMessage($cid, $mid){
    return bot('deleteMessage',[
        'chat_id'=>$cid,
        'message_id'=>$mid
    ]);
}

function replyKeyboard($key){
    return json_encode(['keyboard'=>$key, 'resize_keyboard'=>true]);
}

function getName($id){
    $getname = bot('getChat',['chat_id'=>$id])->result->first_name;
    if(!empty($getname)){
        return $getname;
    }else{
        return bot('getChat',['chat_id'=>$id])->result->title;
    }
}

#================================================

date_default_timezone_set('Asia/Tashkent');
$soat = date('H:i');
$sana = date("d.m.Y");

#================================================

$update = json_decode(file_get_contents('php://input'));

$message = $update->message;
$callback = $update->callback_query;

if (isset($message)) {
    $cid = $message->chat->id;
    $Tc = $message->chat->type;
    
    $text = $message->text;
    $mid = $message->message_id;
    
    $from_id = $message->from->id;
    $name = $message->from->first_name;
    $last = $message->from->last_name;
    
    $photo = $message->photo[count($message->photo) - 1]->file_id;
    
    $video = $message->video;
    $file_id = $video->file_id ?? null;
    $file_name = $video->file_name ?? null;
    
    $document = $message->document;
    $doc_id = $document->file_id ?? null;
    $doc_name = $document->file_name ?? null;
    
    $caption = $message->caption;
}

if (isset($callback)) {
    $data = $callback->data;
    $qid = $callback->id;
    
    $cid = $callback->message->chat->id;
    $mid = $callback->message->message_id;
    
    $from_id = $callback->from->id;
    $name = $callback->from->first_name;
}

#=================================================

// Ma'lumotlar bazasi jadvallarini yaratish
mysqli_query($connect,"CREATE TABLE IF NOT EXISTS data(
    `id` int(20) auto_increment primary key,
    `file_name` varchar(256),
    `file_id` varchar(256),
    `file_type` varchar(50),
    `film_name` varchar(256),
    `film_date` varchar(256)
)");

mysqli_query($connect,"CREATE TABLE IF NOT EXISTS settings(
    `id` int(20) auto_increment primary key,
    `kino` varchar(256),
    `kino2` varchar(256)
)");

mysqli_query($connect,"CREATE TABLE IF NOT EXISTS user_id(
    `uid` int(20) auto_increment primary key,
    `id` varchar(256),
    `step` varchar(256),
    `ban` varchar(256),
    `lastmsg` varchar(256),
    `sana` varchar(256)
)");

mysqli_query($connect,"CREATE TABLE IF NOT EXISTS texts(
    `id` int(20) auto_increment primary key,
    `start` varchar(500)
)");

// Boshlang'ich matn
$result = mysqli_query($connect,"SELECT * FROM `texts` WHERE `id` = 1");
if(mysqli_num_rows($result) == 0){
    mysqli_query($connect,"INSERT INTO `texts`(`id`, `start`) VALUES ('1','8J+RiyBBc3NhbG9tdSBhbGF5a3VtIHtuYW1lfSEg8J+SpQ0KDQrinI3wn4+7IE1haGZpeSBrYW5hbGRhZ2kgbWF0ZXJpYWxsYXJuaSBxaWRpcmlzaCB1Y2h1biBrb2RsYXJkYW4gZm95ZGFsYW5pbmcuDQrwn5SlIFRhZmxpeWEga2FuYWxpOiBAdGFmbGl5YV9rYW5hbA0K8J+agCDQodC+0LfQtNCw0L3QuNC1INGB0L7RhdC+0LTRj9GJ0LjQtSDRg9C30L3QsNGC0Ywg0L3QsCDRgdCw0LnRgtC+0Lwg0LrRg9C/0LjRgtGMINGB0L/QsNC80YMg0L3QtSDQv9GA0L7RgdGC0LDQstC70Y/RjtGJ0LXQuS4=')");
}

if($Tc == "private"){
    $result = mysqli_query($connect,"SELECT * FROM `user_id` WHERE `id` = $cid");
    if(mysqli_num_rows($result) == 0){
        mysqli_query($connect,"INSERT INTO `user_id`(`id`,`step`,`sana`,`ban`) VALUES ('$cid','0','$sana | $soat','0')");
    }else{
        mysqli_query($connect,"UPDATE user_id SET sana = '$sana | $soat' WHERE id = $cid");
    }
}

$user = mysqli_fetch_assoc(mysqli_query($connect, "SELECT * FROM `user_id` WHERE `id` = $cid"));
$step = $user['step'] ?? '0';
$ban = $user['ban'] ?? '0';
$lastmsg = $user['lastmsg'] ?? '';

if ($ban == 1) exit();

#=================================================

$panel = replyKeyboard([
    [['text'=>"📊 Statistika"]],
    [['text'=>"🎬 Material qo'shish"],['text'=>"🗑️ Material o'chirish"]],
    [['text'=>"👨‍💼 Adminlar"],['text'=>"✍️ Xabar yuborish"]],
    [['text'=>"🔴 Blocklash"],['text'=>"🟢 Blockdan olish"]],
    [['text'=>"⬇️ Panelni Yopish"]],
]);

$cancel = replyKeyboard([
    [['text'=>"◀️ Orqaga"]]
]);

$removeKey = json_encode(['remove_keyboard'=>true]);

$admins = $owners;
$admin_file = "admin/admins.txt";
if(file_exists($admin_file)){
    $additional_admins = explode("\n", file_get_contents($admin_file));
    $admins = array_merge($owners, $additional_admins);
}

#=================================================

// STICKERLI START XABARI
if($text == "/start"){
    $keyBot = json_encode(['inline_keyboard'=>[
        [['text'=>"🔍 Materiallarni ko'rish",'url'=>"https://t.me/".RECOMMEND_CHANNEL]],
        [['text'=>"⭐ Tavsiya kanali",'url'=>"https://t.me/".RECOMMEND_CHANNEL]]
    ]]);
    
    $setting = mysqli_fetch_assoc(mysqli_query($connect, "SELECT * FROM texts WHERE id = 1"));
    $start_text = str_replace(
        ["{name}","{time}"],
        ["<a href='tg://user?id=$cid'>$name</a>","$sana | $soat"],
        base64_decode($setting['start'])
    );
    
    // Sticker yuborish
    bot('sendSticker',[
        'chat_id'=>$cid,
        'sticker'=>'CAACAgIAAxkBAAIBIWgAAW6jAAEwAAE1uQABPlr9AAE0b3YAAp0uAAKJEvFJAAHcN7c4AAHdLzAE'
    ]);
    
    sendMessage($cid, $start_text, $keyBot);
    mysqli_query($connect, "UPDATE `user_id` SET `lastmsg` = 'start', `step` = '0' WHERE `id` = $cid");
    exit();
}

// YORDAM BUYRUQI
if($text == "/help"){
    $keyBot = json_encode(['inline_keyboard'=>[
        [['text'=>"🔍 Materiallarni ko'rish",'url'=>"https://t.me/".RECOMMEND_CHANNEL]],
        [['text'=>"⭐ Tavsiya kanali",'url'=>"https://t.me/".RECOMMEND_CHANNEL]]
    ]]);
    
    sendMessage($cid, "🎯 <b>Bot buyruqlari:</b>\n\n".
        "✨ /start - Botni ishga tushirish\n".
        "🔍 /help - Yordam olish\n".
        "🎲 /rand - Tasodifiy material\n".
        "👨‍💻 /dev - Dasturchi\n\n".
        "📁 <b>Materiallarni ko'rish uchun kod yuboring yoki tasodifiy materialni oling.</b>", $keyBot);
    exit();
}

// TASODIFIY MATERIAL
if($text == "/rand"){
    $total = mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) as count FROM `data`"))['count'];
    if($total > 0){
        $random_id = rand(1, $total);
        $text = $random_id;
    }else{
        sendMessage($cid, "❌ <b>Hozircha materiallar mavjud emas!</b>");
        exit();
    }
}

// KOD ORQALI MATERIAL QIDIRISH
if(isset($text) && $lastmsg == "start" && !in_array($text, ['/start','/help','/rand','/dev']) && !in_array($cid, $admins)){
    if(mb_stripos($text,"/start ")!==false){
        $text = explode(" ",$text)[1];
    }
    
    if(is_numeric($text)){
        $res = mysqli_query($connect, "SELECT * FROM `data` WHERE `id` = '$text'");
        $row = mysqli_fetch_assoc($res);
        
        if($row){
            $fname = base64_decode($row['film_name']);
            $f_id = $row['file_id'];
            $file_type = $row['file_type'];
            
            $keyBot = json_encode(['inline_keyboard'=>[
                [['text'=>"⭐ Tavsiya kanali",'url'=>"https://t.me/".RECOMMEND_CHANNEL]],
                [['text'=>"🔍 Boshqa materiallar",'url'=>"https://t.me/".RECOMMEND_CHANNEL]]
            ]]);
            
            // File type bo'yicha yuborish
            switch($file_type){
                case 'video':
                    sendVideo($cid, $f_id, "🎬 <b>$fname</b>\n\n📅 Yuklangan: {$row['film_date']}", $keyBot);
                    break;
                case 'photo':
                    sendPhoto($cid, $f_id, "🖼️ <b>$fname</b>\n\n📅 Yuklangan: {$row['film_date']}", $keyBot);
                    break;
                case 'document':
                    sendDocument($cid, $f_id, "📄 <b>$fname</b>\n\n📅 Yuklangan: {$row['film_date']}", $keyBot);
                    break;
                default:
                    sendMessage($cid, "📁 <b>$fname</b>\n\n📅 Yuklangan: {$row['film_date']}", $keyBot);
            }
        }else{
            sendMessage($cid, "❌ <b>$text kodli material topilmadi!</b>\n\n🔍 <i>Boshqa kod kiriting yoki /rand buyrug'i bilan tasodifiy material oling.</i>");
        }
    }else{
        sendMessage($cid, "⚠️ <b>Faqat raqamlardan foydalaning!</b>\n\n📝 <i>Material kodi faqat raqamlardan iborat bo'ladi.</i>");
    }
    exit();
}

#=================================================
# ADMIN PANELI
#=================================================

// ADMIN PANEL
if(($text == "/panel" || $text == "/admin" || $text == "◀️ Orqaga") && in_array($cid, $admins)){
    sendMessage($cid, "👨‍💼 <b>Boshqaruv paneliga xush kelibsiz!</b>\n\n🛠️ <i>Quyidagi tugmalardan birini tanlang:</i>", $panel);
    mysqli_query($connect, "UPDATE `user_id` SET `lastmsg` = 'panel', `step` = '0' WHERE `id` = $cid");
    exit();
}

// PANELNI YOPISH
if ($text == "⬇️ Panelni Yopish" && in_array($cid, $admins)){
    sendMessage($cid, "✅ <b>Panel yopildi</b>\n\n🔄 Yangilash: /start", $removeKey);
    mysqli_query($connect, "UPDATE `user_id` SET `lastmsg` = 'start', `step` = '0' WHERE `id` = $cid");
    exit();
}

// MATERIAL QO'SHISH
if ($text == "🎬 Material qo'shish" && in_array($cid, $admins)){
    sendMessage($cid, "📁 <b>Maxfiy kanalga yubormoqchi bo'lgan materialingizni yuboring:</b>\n\n🎥 Video\n🖼️ Rasm\n📄 Dokument\n\nℹ️ <i>Materialga sarlavha (caption) qo'shing</i>", $cancel);
    mysqli_query($connect, "UPDATE `user_id` SET `step` = 'add_material' WHERE `id` = $cid");
    exit();
}

// MATERIALNI QABUL QILISH
if($step == "add_material" && in_array($cid, $admins)){
    $file_id = null;
    $file_type = null;
    
    if(isset($video)){
        $file_id = $video->file_id;
        $file_type = "video";
    }elseif(isset($photo)){
        $file_id = $photo;
        $file_type = "photo";
    }elseif(isset($document)){
        $file_id = $document->file_id;
        $file_type = "document";
    }
    
    if($file_id && $caption){
        // Maxfiy kanalga yuborish
        $message_id = null;
        switch($file_type){
            case 'video':
                $result = sendVideo(SECRET_CHANNEL, $file_id, $caption);
                break;
            case 'photo':
                $result = sendPhoto(SECRET_CHANNEL, $file_id, $caption);
                break;
            case 'document':
                $result = sendDocument(SECRET_CHANNEL, $file_id, $caption);
                break;
        }
        
        if($result && $result->ok){
            $message_id = $result->result->message_id;
            
            // Bazaga saqlash
            $last_id = mysqli_fetch_assoc(mysqli_query($connect,"SELECT MAX(id) as max_id FROM `data`"))['max_id'] ?? 0;
            $new_id = $last_id + 1;
            
            $save = mysqli_query($connect,"INSERT INTO data (`file_name`, `file_id`, `file_type`, `film_name`, `film_date`) VALUES (
                '".base64_encode($caption)."',
                '$file_id',
                '$file_type',
                '".base64_encode($caption)."',
                '$sana'
            )");
            
            if($save){
                sendMessage($cid, "✅ <b>Material muvaffaqiyatli qo'shildi!</b>\n\n🔢 <b>Kod:</b> <code>$new_id</code>\n📝 <b>Sarlavha:</b> $caption\n📁 <b>Tur:</b> $file_type\n\n👀 <a href='https://t.me/".SECRET_CHANNEL."/$message_id'>Maxfiy kanaldagi post</a>", $panel);
            }else{
                sendMessage($cid, "❌ <b>Bazaga saqlashda xatolik!</b>", $panel);
            }
        }else{
            sendMessage($cid, "❌ <b>Maxfiy kanalga yuborishda xatolik!</b>\n\n🔧 <i>Bot kanalda admin ekanligini tekshiring.</i>", $panel);
        }
        
        mysqli_query($connect, "UPDATE `user_id` SET `step` = '0' WHERE `id` = $cid");
    }else{
        sendMessage($cid, "⚠️ <b>Material va sarlavha (caption) jo'nating!</b>\n\n📝 <i>Materialga sarlavha qo'shishni unutmang.</i>");
    }
    exit();
}

// MATERIAL O'CHIRISH
if ($text == "🗑️ Material o'chirish" && in_array($cid, $admins)){
    sendMessage($cid, "🗑️ <b>O'chirmoqchi bo'lgan material kodingizni yuboring:</b>", $cancel);
    mysqli_query($connect, "UPDATE `user_id` SET `step` = 'delete_material' WHERE `id` = $cid");
    exit();
}

if($step == "delete_material" && in_array($cid, $admins) && is_numeric($text)){
    $res = mysqli_query($connect, "SELECT * FROM `data` WHERE `id` = '$text'");
    if(mysqli_num_rows($res) > 0){
        mysqli_query($connect, "DELETE FROM `data` WHERE `id` = '$text'");
        sendMessage($cid, "✅ <b>$text kodli material o'chirildi!</b>", $panel);
    }else{
        sendMessage($cid, "❌ <b>$text kodli material topilmadi!</b>", $panel);
    }
    mysqli_query($connect, "UPDATE `user_id` SET `step` = '0' WHERE `id` = $cid");
    exit();
}

// STATISTIKA
if($text == "📊 Statistika" && in_array($cid, $admins)){
    $users_count = mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) as count FROM `user_id`"))['count'];
    $materials_count = mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) as count FROM `data`"))['count'];
    $active_users = mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) as count FROM `user_id` WHERE `sana` != 'tark'"))['count'];
    
    sendMessage($cid, "📈 <b>Bot statistikasi:</b>\n\n".
        "👥 <b>Jami foydalanuvchilar:</b> $users_count ta\n".
        "✅ <b>Faol foydalanuvchilar:</b> $active_users ta\n".
        "📁 <b>Materiallar soni:</b> $materials_count ta\n".
        "🕐 <b>Soat:</b> $soat\n".
        "📅 <b>Sana:</b> $sana");
    exit();
}

// XABAR YUBORISH
if($text == "✍️ Xabar yuborish" && in_array($cid, $admins)){
    sendMessage($cid, "📢 <b>Barcha foydalanuvchilarga yubormoqchi bo'lgan xabaringizni yuboring:</b>", $cancel);
    mysqli_query($connect, "UPDATE `user_id` SET `step` = 'broadcast' WHERE `id` = $cid");
    exit();
}

if($step == "broadcast" && in_array($cid, $admins)){
    $sent = 0;
    $failed = 0;
    $total = 0;
    
    $msg = sendMessage($cid, "🔄 <b>Xabar yuborilmoqda...</b>\n\n✅ Yuborildi: 0\n❌ Xatolik: 0")->result->message_id;
    
    $result = mysqli_query($connect, "SELECT * FROM `user_id` WHERE `ban` = '0'");
    while($row = mysqli_fetch_assoc($result)){
        $total++;
        $user_id = $row['id'];
        $send_result = sendMessage($user_id, $text);
        
        if($send_result && $send_result->ok){
            $sent++;
        }else{
            $failed++;
            mysqli_query($connect,"UPDATE user_id SET ban = '1' WHERE id = $user_id");
        }
        
        // Progress yangilash har 10 ta yuborilganda
        if($total % 10 == 0){
            editMessageText($cid, $msg, "🔄 <b>Xabar yuborilmoqda...</b>\n\n✅ Yuborildi: $sent\n❌ Xatolik: $failed\n📊 Jami: $total");
        }
    }
    
    deleteMessage($cid, $msg);
    sendMessage($cid, "✅ <b>Xabar yuborish tugatildi!</b>\n\n✅ Yuborildi: $sent\n❌ Xatolik: $failed\n📊 Jami: $total", $panel);
    mysqli_query($connect, "UPDATE `user_id` SET `step` = '0' WHERE `id` = $cid");
    exit();
}

// BLOKLASH
if ($text == "🔴 Blocklash" && in_array($cid, $admins)){
    sendMessage($cid, "🔴 <b>Bloklamoqchi bo'lgan foydalanuvchi ID sini yuboring:</b>", $cancel);
    mysqli_query($connect, "UPDATE `user_id` SET `step` = 'block_user' WHERE `id` = $cid");
    exit();
}

if($step == "block_user" && in_array($cid, $admins) && is_numeric($text)){
    mysqli_query($connect, "UPDATE `user_id` SET `ban` = '1' WHERE `id` = '$text'");
    sendMessage($cid, "✅ <b>$text bloklandi!</b>", $panel);
    mysqli_query($connect, "UPDATE `user_id` SET `step` = '0' WHERE `id` = $cid");
    exit();
}

// BLOKDAN OLISH
if ($text == "🟢 Blockdan olish" && in_array($cid, $admins)){
    sendMessage($cid, "🟢 <b>Blokdan chiqarmoqchi bo'lgan foydalanuvchi ID sini yuboring:</b>", $cancel);
    mysqli_query($connect, "UPDATE `user_id` SET `step` = 'unblock_user' WHERE `id` = $cid");
    exit();
}

if($step == "unblock_user" && in_array($cid, $admins) && is_numeric($text)){
    mysqli_query($connect, "UPDATE `user_id` SET `ban` = '0' WHERE `id` = '$text'");
    sendMessage($cid, "✅ <b>$123 blokdan olindi!</b>", $panel);
    mysqli_query($connect, "UPDATE `user_id` SET `step` = '0' WHERE `id` = $cid");
    exit();
}

// ADMINLAR BOSHQARISHI
if($text == "👨‍💼 Adminlar" && in_array($cid, $admins)){
    $keyBot = json_encode(['inline_keyboard'=>[
        [['text'=>"➕ Admin qo'shish",'callback_data'=>"add_admin"]],
        [['text'=>"📋 Adminlar ro'yxati",'callback_data'=>"list_admin"]],
        [['text'=>"🗑️ Admin o'chirish",'callback_data'=>"remove_admin"]]
    ]]);
    
    sendMessage($cid, "👨‍💼 <b>Adminlar boshqaruvi</b>\n\nQuyidagi tugmalardan birini tanlang:", $keyBot);
    exit();
}

if($data == "list_admin"){
    $admins_list = file_exists($admin_file) ? file_get_contents($admin_file) : "Asosiy adminlar: ".implode(", ", $owners);
    $keyBot = json_encode(['inline_keyboard'=>[
        [['text'=>"◀️ Orqaga",'callback_data'=>"admin_back"]]
    ]]);
    
    editMessageText($cid, $mid, "👮 <b>Adminlar ro'yxati:</b>\n\n<code>$admins_list</code>", $keyBot);
}

if($data == "add_admin"){
    deleteMessage($cid, $mid);
    sendMessage($cid, "➕ <b>Yangi admin ID sini yuboring:</b>", $cancel);
    mysqli_query($connect, "UPDATE `user_id` SET `step` = 'add_admin' WHERE `id` = $cid");
}

if($step == "add_admin" && in_array($cid, $owners) && is_numeric($text)){
    if(!in_array($text, $admins)){
        file_put_contents($admin_file, "\n$text", FILE_APPEND);
        sendMessage($cid, "✅ <b>$123 yangi admin qo'shildi!</b>", $panel);
    }else{
        sendMessage($cid, "⚠️ <b>Bu admin allaqachon mavjud!</b>", $panel);
    }
    mysqli_query($connect, "UPDATE `user_id` SET `step` = '0' WHERE `id` = $cid");
}

if($data == "remove_admin"){
    deleteMessage($cid, $mid);
    sendMessage($cid, "🗑️ <b>O'chirmoqchi bo'lgan admin ID sini yuboring:</b>", $cancel);
    mysqli_query($connect, "UPDATE `user_id` SET `step` = 'remove_admin' WHERE `id` = $cid");
}

if($step == "remove_admin" && in_array($cid, $owners) && is_numeric($text)){
    if(in_array($text, $admins) && !in_array($text, $owners)){
        $admins_list = file_get_contents($admin_file);
        $new_admins = str_replace($text, '', $admins_list);
        file_put_contents($admin_file, $new_admins);
        sendMessage($cid, "✅ <b>$123 adminlik huquqi olindi!</b>", $panel);
    }else{
        sendMessage($cid, "⚠️ <b>Asosiy adminni o'chirib bo'lmaydi!</b>", $panel);
    }
    mysqli_query($connect, "UPDATE `user_id` SET `step` = '0' WHERE `id` = $cid");
}

if($data == "admin_back"){
    deleteMessage($cid, $mid);
    sendMessage($cid, "👨‍💼 <b>Boshqaruv paneliga xush kelibsiz!</b>", $panel);
}

// DASTURCHI
if($text == "/dev"){
    $keyBot = json_encode(['inline_keyboard'=>[
        [['text'=>"👨‍💻 Dasturchi",'url'=>"https://t.me/alimov_8k"]],
        [['text'=>"🤖 Boshqa botlar",'url'=>"https://t.me/alimov_8k"]]
    ]]);
    
    sendMessage($cid, "👨‍💻 <b>Bot dasturchisi: @alimov_8k</b>\n\n".
        "🚀 <i>Sifatli va tezkor botlar yasab beramiz!</i>\n\n".
        "📊 Portfolio: @alimov_8k", $keyBot);
    exit();
}

// NOMA'LUM BUYRUQ
if(isset($text) && $Tc == "private" && !in_array($cid, $admins)){
    sendMessage($cid, "❓ <b>Noma'lum buyruq!</b>\n\n".
        "ℹ️ Yordam olish uchun /help buyrug'ini yuboring.\n".
        "🔍 Material qidirish uchun kod yuboring.");
}

?>