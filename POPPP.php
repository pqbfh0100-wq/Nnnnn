<?php

ob_start();
define('API_KEY','8322006105:AAF2wdtppuHDJ4u1MzX9VIyCr5Qhq6VtIkk');
function bot($method,$datas=[]){
$url = "https://api.telegram.org/bot".API_KEY."/".$method;
$ch = curl_init();
curl_setopt($ch,CURLOPT_URL,$url);
curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
curl_setopt($ch,CURLOPT_POSTFIELDS,$datas);
$res = curl_exec($ch);
if(curl_error($ch)){
var_dump(curl_error($ch));
}else{
return json_decode($res);
}
}

$update = json_decode(file_get_contents('php://input'));
$message = $update->message;
$chat_id = $message->chat->id;
$text = $message->text;
$chat_id2 = $update->callback_query->message->chat->id;
$message_id = $update->callback_query->message->message_id;
$data = $update->callback_query->data;
$from = $update->inline_query->from->id;
$inlineq = $update->inline_query->query;
include "p/$inlineq.php";
include "p/$id/key.php";
if($inlineq){
   include "p/$inlineq.php";
}
$us = file_get_contents("us.txt"); 
$memb = explode("\n", $us);
if($text=="/us"){
$co = count($memb);
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"$co"
]); }
        if($text == "/start"){
if(!in_array($chat_id, $memb) ) {
file_put_contents("us.txt", "\n$chat_id", FILE_APPEND); }
            mkdir("p");
            mkdir("p/$chat_id");
            bot('sendMessage',[
            'chat_id'=>$chat_id,
            'text'=>"مرحبا بك 😄👋 في بوت عمل منشورات ماركدون وكيبورد شفاف 💻 \n مميزات البوت بعد انتهائك يعطيك كود للنشر في اي مكان 🀄 \n اول بوت عربي يعمل بهذه الطريقه 🍂",
            'parse_mode'=>"markdown",
            'reply_markup'=>json_encode([
            'inline_keyboard'=>[
            [
            ['text'=>"منشور ماركدون 💡",'callback_data'=>"mark"],
            ['text'=>"منشور شفاف 💯",'callback_data'=>"list"]
            ],
[['text'=>"تابع 💭", 'url'=>"t.me/team_am"]]
            ]
            ]) 
            ]);
            }

            $cid = $update->callback_query->from->id;
            if($data=="mark"){
                file_put_contents("p/$cid/mode.txt", "mark");  
                bot('editMessageText',[
                'chat_id'=>$chat_id2,
                'message_id'=>$message_id,
                'text'=>"الان ارسل الرسال التي تريدها مستخدما الاتي 🔍 :- 
                `النص` - لعمل نص رقيق
                *النص* - لعمل نص عريض 
                [النص](الرابط) - لعمل كتابه داخلها رابط
            مثال :- 
            `تيست` [ايفل](t.me/evilapi)"
                ]);
            }
            $id = $message->from->id;
            $mode = file_get_contents("p/$id/mode.txt"); 
            if($text!="/start" and $mode=="mark" ){
                file_put_contents("p/$id/mode.txt", "null");  
            $str = str_shuffle('evilapiprog15');
        $md5 = md5($str);
file_put_contents("p/#$md5.php", 'bot("answerInlineQuery",[
        "inline_query_id"=>$update->inline_query->id,    
        "results" => json_encode([[
            "type"=>"article",
            "id"=>base64_encode(rand(5,555)),
            "title"=>"مشاركة منشورك",
         "input_message_content"=>["parse_mode"=>"HTML","message_text"=>"'.$text.'"],
        ]])
    ]); ');  
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"$text",
'parse_mode'=>"markdown",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"انقر للمشاركه 🔗", 'switch_inline_query'=>"#$md5"]]]
]) 
]);
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"#$md5"
]);
}
  if($data=="list"){
     file_put_contents("p/$cid/mode.txt", "head");  
     file_put_contents("p/$cid/key.php", '<?php
     ');  
    bot('editMessageText',[
    'chat_id'=>$chat_id2,
    'message_id'=>$message_id,
    'text'=>"ارسل الان الكتابه التي تريدها ان تظهر في الاعلى...🔝"
    ]);
  }
  if($text!="/start" and $mode=="head"){
     file_put_contents("p/$id/mode.txt", "num");  
     file_put_contents("p/$id/key.php",'
     $head="'.$text.'";', FILE_APPEND);
  bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"الان ارسل عدد الكيبوردات التي تريدها ... 🔢 \n يمكنك تضمين من 1 الى 6"
]); 
  }
  include "p/$id/key.php";
if($text==1 or $num==1){
   
  if($text!="/start" and $mode=="num"){
      file_put_contents("p/$id/mode.txt", "str1");  
     file_put_contents("p/$id/key.php",'
     $num="'.$text.'";', FILE_APPEND);
     bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"ارسل نص الكيبورد رقم 1 "
]); 
  }
  
  if($text!="/start" and $mode=="str1"){
        file_put_contents("p/$id/mode.txt", "link1");  
     file_put_contents("p/$id/key.php",'
     $str1 = "'.$text.'";', FILE_APPEND);
  bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"الان ارسل رابط الكيبورد رقم 1"
]); 
  }
include "p/$id/key.php";
  if($text!="/start" and $mode=="link1" and $num==1 ){
          file_put_contents("p/$id/mode.txt", "null");  
     file_put_contents("p/$id/key.php",'$link1 = "'.$text.'";', FILE_APPEND);
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"الان انتظر"
]); 
  $str = str_shuffle('emndndsis198373');
$md5 = md5($str);
$put = 'bot("answerInlineQuery",[
        "inline_query_id"=>$update->inline_query->id,    
        "results"=> json_encode([[
            "type"=>"article",
            "id"=>base64_encode(rand(5,555)),
            "title"=>"مشاركة منشورك",  "input_message_content"=>["parse_mode"=>"HTML","message_text"=>"$head"],
            "reply_markup"=>["inline_keyboard"=>[
                [["text"=>"$str","url"=>"$link1"]
                ]
             ]]
        ]])
    ]);';
file_put_contents("p/$id/key.php", "\n$put" ,FILE_APPEND);  
$get = file_get_contents("p/$id/key.php"); 
file_put_contents("p/#$md5.php", "$get", FILE_APPEND); 
include "p/$id/key.php";
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"$head",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"$str1", 'url'=>"$link1"]],
[['text'=>'مشاركه منشورك 💭', 'switch_inline_query'=>"#$md5"]]
]
]) 
]); 
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"#$md5"
]); 
   }
   }
if($text==2 or $num==2){
   
  if($text!="/start" and $mode=="num"){
      file_put_contents("p/$id/mode.txt", "str1");  
     file_put_contents("p/$id/key.php",'
     $num="'.$text.'";', FILE_APPEND);
     bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"ارسل نص الكيبورد رقم 1 "
]); 
  }
  
  if($text!="/start" and $mode=="str1"){
        file_put_contents("p/$id/mode.txt", "link1");  
     file_put_contents("p/$id/key.php",'
     $str1 = "'.$text.'";', FILE_APPEND);
  bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"الان ارسل رابط الكيبورد رقم 1"
]); 
  }
include "p/$id/key.php";
      if($text!="/start" and $mode=="link1" ){
      file_put_contents("p/$id/mode.txt", "str2");  
     file_put_contents("p/$id/key.php",'
     $link1="'.$text.'";', FILE_APPEND);
     bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"ارسل نص الكيبورد رقم 2"
]); 
  }
  
  if($text!="/start" and $mode=="str2" ){
        file_put_contents("p/$id/mode.txt", "link2");  
     file_put_contents("p/$id/key.php",'
     $str2 = "'.$text.'";', FILE_APPEND);
  bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"الان ارسل رابط الكيبورد رقم 2"
]); 
  }

  if($text!="/start" and $mode=="link2" and $num==2 ){
          file_put_contents("p/$id/mode.txt", "null");  
     file_put_contents("p/$id/key.php",'$link2 = "'.$text.'";', FILE_APPEND);
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"الان انتظر"
]); 
  $str = str_shuffle('emndndsis198373');
$md5 = md5($str);
$put = 'bot("answerInlineQuery",[
        "inline_query_id"=>$update->inline_query->id,    
        "results" => json_encode([[
            "type"=>"article",
            "id"=>base64_encode(rand(5,555)),
            "title"=>"مشاركة منشورك",
         "input_message_content"=>["parse_mode"=>"HTML","message_text"=>"$head"],
            "reply_markup"=>["inline_keyboard"=>[
                [["text"=>"$str1","url"=>"$link1"]],
[["text"=>"$str2","url"=>"$link2"]],
             ]]
        ]])
    ]); ';
file_put_contents("p/$id/key.php", "\n$put" ,FILE_APPEND);  
$get = file_get_contents("p/$id/key.php"); 
file_put_contents("p/#$md5.php", "$get", FILE_APPEND); 
include "p/$id/key.php";
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"$head",
'reply_markup'=>json_encode([
'inline_keyboard'=>[ 
[['text'=>"$str1", 'url'=>"$link1"]],
[['text'=>"$str2", 'url'=>"$link2"]],
[['text'=>"مشاركه منشورك 💭", 'switch_inline_query'=>"#$md5"]]

]
]) 
]);    
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"#$md5"
]); 
   }

   }
if($text==3 or $num==3){

  if($text!="/start" and $mode=="num"){
      file_put_contents("p/$id/mode.txt", "str1");  
     file_put_contents("p/$id/key.php",'
     $num="'.$text.'";', FILE_APPEND);
     bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"ارسل نص الكيبورد رقم 1 "
]); 
  }
  
  if($text!="/start" and $mode=="str1"){
        file_put_contents("p/$id/mode.txt", "link1");  
     file_put_contents("p/$id/key.php",'
     $str1 = "'.$text.'";', FILE_APPEND);
  bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"الان ارسل رابط الكيبورد رقم 1"
]); 
  }
include "p/$id/key.php";
      if($text!="/start" and $mode=="link1" and $num==3 ){
      file_put_contents("p/$id/mode.txt", "str2");  
     file_put_contents("p/$id/key.php",'
     $link1="'.$text.'";', FILE_APPEND);
     bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"ارسل نص الكيبورد رقم 2"
]); 
  }
  
  if($text!="/start" and $mode=="str2" ){
        file_put_contents("p/$id/mode.txt", "link2");  
     file_put_contents("p/$id/key.php",'
     $str2 = "'.$text.'";', FILE_APPEND);
  bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"الان ارسل رابط الكيبورد رقم 2"
]); 
  }
      if($text!="/start" and $mode=="link2" and $num==3 ){
      file_put_contents("p/$id/mode.txt", "str3");  
     file_put_contents("p/$id/key.php",'
     $link2="'.$text.'";', FILE_APPEND);
     bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"ارسل نص الكيبورد رقم 3"
]); 
  }
  
  if($text!="/start" and $mode=="str3" ){
        file_put_contents("p/$id/mode.txt", "link3");  
     file_put_contents("p/$id/key.php",'
     $str3 = "'.$text.'";', FILE_APPEND);
  bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"الان ارسل رابط الكيبورد رقم 3"
]); 
  }

  if($text!="/start" and $mode=="link3" and $num==3 ){
          file_put_contents("p/$id/mode.txt", "null");  
     file_put_contents("p/$id/key.php",'$link3 = "'.$text.'";', FILE_APPEND);
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"الان انتظر"
]); 
  $str = str_shuffle('emndndsis198373');
$md5 = md5($str);
$put = 'bot("answerInlineQuery",[
        "inline_query_id"=>$update->inline_query->id,    
        "results" => json_encode([[
            "type"=>"article",
            "id"=>base64_encode(rand(5,555)),
            "title"=>"مشاركة منشورك",
         "input_message_content"=>["parse_mode"=>"HTML","message_text"=>"$head"],
            "reply_markup"=>["inline_keyboard"=>[
                [["text"=>"$str1","url"=>"$link1"]],
[["text"=>"$str2","url"=>"$link2"]],
[["text"=>"$str3","url"=>"$link3"]],
             ]]
        ]])
    ]);';
file_put_contents("p/$id/key.php", "\n$put" ,FILE_APPEND);  
$get = file_get_contents("p/$id/key.php"); 
file_put_contents("p/#$md5.php", "$get", FILE_APPEND); 
include "p/$id/key.php";
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"$head",
'reply_markup'=>json_encode([
'inline_keyboard'=>[ 
[['text'=>"$str1", 'url'=>"$link1"]],
[['text'=>"$str2", 'url'=>"$link2"]],
[["text"=>"$str3","url"=>"$link3"]],
[['text'=>"مشاركه منشورك 💭", 'switch_inline_query'=>"#$md5"]]
]
]) 
]);    
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"#$md5"
]); 
   }
   }

if($text==4 or $num==4){

  if($text!="/start" and $mode=="num"){
      file_put_contents("p/$id/mode.txt", "str1");  
     file_put_contents("p/$id/key.php",'
     $num="'.$text.'";', FILE_APPEND);
     bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"ارسل نص الكيبورد رقم 1 "
]); 
  }
  
  if($text!="/start" and $mode=="str1"){
        file_put_contents("p/$id/mode.txt", "link1");  
     file_put_contents("p/$id/key.php",'
     $str1 = "'.$text.'";', FILE_APPEND);
  bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"الان ارسل رابط الكيبورد رقم 1"
]); 
  }
include "p/$id/key.php";
      if($text!="/start" and $mode=="link1" and $num==4 ){
      file_put_contents("p/$id/mode.txt", "str2");  
     file_put_contents("p/$id/key.php",'
     $link1="'.$text.'";', FILE_APPEND);
     bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"ارسل نص الكيبورد رقم 2"
]); 
  }
  
  if($text!="/start" and $mode=="str2" ){
        file_put_contents("p/$id/mode.txt", "link2");  
     file_put_contents("p/$id/key.php",'
     $str2 = "'.$text.'";', FILE_APPEND);
  bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"الان ارسل رابط الكيبورد رقم 2"
]); 
  }
      if($text!="/start" and $mode=="link2" and $num==4 ){
      file_put_contents("p/$id/mode.txt", "str3");  
     file_put_contents("p/$id/key.php",'
     $link2="'.$text.'";', FILE_APPEND);
     bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"ارسل نص الكيبورد رقم 3"
]); 
  }
  
  if($text!="/start" and $mode=="str3" ){
        file_put_contents("p/$id/mode.txt", "link3");  
     file_put_contents("p/$id/key.php",'
     $str3 = "'.$text.'";', FILE_APPEND);
  bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"الان ارسل رابط الكيبورد رقم 3"
]); 
  }

  if($text!="/start" and $mode=="link3" and $num==4 ){
          file_put_contents("p/$id/mode.txt", "str4");  
     file_put_contents("p/$id/key.php",'$link3 = "'.$text.'";', FILE_APPEND);
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"ارسل نص الكيبورد رقم 4"
]); 
   }
   
     if($text!="/start" and $mode=="str4" ){
        file_put_contents("p/$id/mode.txt", "link4");  
     file_put_contents("p/$id/key.php",'
     $str4 = "'.$text.'";', FILE_APPEND);
  bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"الان ارسل رابط الكيبورد رقم 4"
]); 
  }
if ($text != "/start" and $mode == "link4" and $num == 4) {
	          file_put_contents("p/$id/mode.txt", "null");  
     file_put_contents("p/$id/key.php",'$link4 = "'.$text.'";', FILE_APPEND);
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"الان انتظر"
]); 
  $str = str_shuffle('emndndsis198373');
$md5 = md5($str);
$put = 'bot("answerInlineQuery",[
        "inline_query_id"=>$update->inline_query->id,    
        "results" => json_encode([[
            "type"=>"article",
            "id"=>base64_encode(rand(5,555)),
            "title"=>"مشاركة منشورك",
         "input_message_content"=>["parse_mode"=>"HTML","message_text"=>"$head"],
            "reply_markup"=>["inline_keyboard"=>[
                [["text"=>"$str1","url"=>"$link1"]],
[["text"=>"$str2","url"=>"$link2"]],
[["text"=>"$str3","url"=>"$link3"]],
[["text"=>"$str4","url"=>"$link4"]],
             ]]
        ]])
    ]);';
file_put_contents("p/$id/key.php", "\n$put" ,FILE_APPEND);  
$get = file_get_contents("p/$id/key.php"); 
file_put_contents("p/#$md5.php", "$get", FILE_APPEND); 
include "p/$id/key.php";
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"$head",
'reply_markup'=>json_encode([
'inline_keyboard'=>[ 
[['text'=>"$str1", 'url'=>"$link1"]],
[['text'=>"$str2", 'url'=>"$link2"]],
[["text"=>"$str3","url"=>"$link3"]],
[["text"=>"$str4","url"=>"$link4"]],
[['text'=>"مشاركه منشورك 💭", 'switch_inline_query'=>"#$md5"]]
]
]) 
]);    
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"#$md5"
]); 
}
}
if($text==5 or $num==5){

  if($text!="/start" and $mode=="num"){
      file_put_contents("p/$id/mode.txt", "str1");  
     file_put_contents("p/$id/key.php",'
     $num="'.$text.'";', FILE_APPEND);
     bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"ارسل نص الكيبورد رقم 1 "
]); 
  }
  
  if($text!="/start" and $mode=="str1" and $num==5){
        file_put_contents("p/$id/mode.txt", "link1");  
     file_put_contents("p/$id/key.php",'
     $str1 = "'.$text.'";', FILE_APPEND);
  bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"الان ارسل رابط الكيبورد رقم 1"
]); 
  }
include "p/$id/key.php";
      if($text!="/start" and $mode=="link1" and $num==5 ){
      file_put_contents("p/$id/mode.txt", "str2");  
     file_put_contents("p/$id/key.php",'
     $link1="'.$text.'";', FILE_APPEND);
     bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"ارسل نص الكيبورد رقم 2"
]); 
  }
  
  if($text!="/start" and $mode=="str2" and $num==5  ){
        file_put_contents("p/$id/mode.txt", "link2");  
     file_put_contents("p/$id/key.php",'
     $str2 = "'.$text.'";', FILE_APPEND);
  bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"الان ارسل رابط الكيبورد رقم 2"
]); 
  }
      if($text!="/start" and $mode=="link2" and $num==5 ){
      file_put_contents("p/$id/mode.txt", "str3");  
     file_put_contents("p/$id/key.php",'
     $link2="'.$text.'";', FILE_APPEND);
     bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"ارسل نص الكيبورد رقم 3"
]); 
  }
  
  if($text!="/start" and $mode=="str3" and $num==5){
        file_put_contents("p/$id/mode.txt", "link3");  
     file_put_contents("p/$id/key.php",'
     $str3 = "'.$text.'";', FILE_APPEND);
  bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"الان ارسل رابط الكيبورد رقم 3"
]); 
  }

  if($text!="/start" and $mode=="link3" and $num==5 ){
          file_put_contents("p/$id/mode.txt", "str4");  
     file_put_contents("p/$id/key.php",'$link3 = "'.$text.'";', FILE_APPEND);
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"ارسل نص الكيبورد رقم 4"
]); 
   }
   
     if($text!="/start" and $mode=="str4" and $num==5){
        file_put_contents("p/$id/mode.txt", "link4");  
     file_put_contents("p/$id/key.php",'
     $str4 = "'.$text.'";', FILE_APPEND);
  bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"الان ارسل رابط الكيبورد رقم 4"
]); 
  }
if ($text =!"/start" and $mode == "link4" and $num==5) {
	          file_put_contents("p/$id/mode.txt", "str5");  
     file_put_contents("p/$id/key.php",'$link4 = "'.$text.'";', FILE_APPEND);
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"ارسل نص الكيبورد رقم 5"
]);  
}
    if($text!="/start" and $mode=="str5" and $num==5){
        file_put_contents("p/$id/mode.txt", "link5");  
     file_put_contents("p/$id/key.php",'
     $str5 = "'.$text.'";', FILE_APPEND);
  bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"الان ارسل رابط الكيبورد رقم 5"
]); 
  }
  if ($text =!"/start" and $mode == "link5" and $num==5) {
	          file_put_contents("p/$id/mode.txt", "null");  
     file_put_contents("p/$id/key.php",'$link5 = "'.$text.'";', FILE_APPEND);
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"الان انتظر"
]); 
  $str = str_shuffle('emndndsis198373');
$md5 = md5($str);
$put = 'bot("answerInlineQuery",[
        "inline_query_id"=>$update->inline_query->id,    
        "results" => json_encode([[
            "type"=>"article",
            "id"=>base64_encode(rand(5,555)),
            "title"=>"مشاركة منشورك",
         "input_message_content"=>["parse_mode"=>"HTML","message_text"=>"$head"],
            "reply_markup"=>["inline_keyboard"=>[
                [["text"=>"$str1","url"=>"$link1"]],
[["text"=>"$str2","url"=>"$link2"]],
[["text"=>"$str3","url"=>"$link3"]],
[["text"=>"$str4","url"=>"$link4"]],
[["text"=>"$str5","url"=>"$link5"]],
             ]]
        ]])
    ]);';
file_put_contents("p/$id/key.php", "\n$put" ,FILE_APPEND);  
$get = file_get_contents("p/$id/key.php"); 
file_put_contents("p/#$md5.php", "$get", FILE_APPEND); 
include "p/$id/key.php";
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"$head",
'reply_markup'=>json_encode([
'inline_keyboard'=>[ 
[['text'=>"$str1", 'url'=>"$link1"]],
[['text'=>"$str2", 'url'=>"$link2"]],
[["text"=>"$str3","url"=>"$link3"]],
[["text"=>"$str4","url"=>"$link4"]],
[["text"=>"$str5","url"=>"$link5"]],
[['text'=>"مشاركه منشورك 💭", 'switch_inline_query'=>"#$md5"]]
]
]) 
]);    
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"#$md5"
]); 
}
}
if($text==6 or $num==6){

  if($text!="/start" and $mode=="num"){
      file_put_contents("p/$id/mode.txt", "str1");  
     file_put_contents("p/$id/key.php",'
     $num="'.$text.'";', FILE_APPEND);
     bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"ارسل نص الكيبورد رقم 1 "
]); 
  }
  
  if($text!="/start" and $mode=="str1" and $num==6){
        file_put_contents("p/$id/mode.txt", "link1");  
     file_put_contents("p/$id/key.php",'
     $str1 = "'.$text.'";', FILE_APPEND);
  bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"الان ارسل رابط الكيبورد رقم 1"
]); 
  }
include "p/$id/key.php";
      if($text!="/start" and $mode=="link1" and $num==6){
      file_put_contents("p/$id/mode.txt", "str2");  
     file_put_contents("p/$id/key.php",'
     $link1="'.$text.'";', FILE_APPEND);
     bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"ارسل نص الكيبورد رقم 2"
]); 
  }
  
  if($text!="/start" and $mode=="str2" and $num==6){
        file_put_contents("p/$id/mode.txt", "link2");  
     file_put_contents("p/$id/key.php",'
     $str2 = "'.$text.'";', FILE_APPEND);
  bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"الان ارسل رابط الكيبورد رقم 2"
]); 
  }
      if($text!="/start" and $mode=="link2" and $num==6){
      file_put_contents("p/$id/mode.txt", "str3");  
     file_put_contents("p/$id/key.php",'
     $link2="'.$text.'";', FILE_APPEND);
     bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"ارسل نص الكيبورد رقم 3"
]); 
  }
  
  if($text!="/start" and $mode=="str3" and $num==6){
        file_put_contents("p/$id/mode.txt", "link3");  
     file_put_contents("p/$id/key.php",'
     $str3 = "'.$text.'";', FILE_APPEND);
  bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"الان ارسل رابط الكيبورد رقم 3"
]); 
  }

  if($text!="/start" and $mode=="link3" and $num==6){
          file_put_contents("p/$id/mode.txt", "str4");  
     file_put_contents("p/$id/key.php",'$link3 = "'.$text.'";', FILE_APPEND);
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"ارسل نص الكيبورد رقم 4"
]); 
   }
   
     if($text!="/start" and $mode=="str4" and $num==6){
        file_put_contents("p/$id/mode.txt", "link4");  
     file_put_contents("p/$id/key.php",'
     $str4 = "'.$text.'";', FILE_APPEND);
  bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"الان ارسل رابط الكيبورد رقم 4"
]); 
  }
if ($text =!"/start" and $mode == "link4" and $num==6) {
	          file_put_contents("p/$id/mode.txt", "str5");  
     file_put_contents("p/$id/key.php",'$link4 = "'.$text.'";', FILE_APPEND);
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"ارسل نص الكيبورد رقم 5"
]);  
}
    if($text!="/start" and $mode=="str5" and $num==6){
        file_put_contents("p/$id/mode.txt", "link5");  
     file_put_contents("p/$id/key.php",'
     $str5 = "'.$text.'";', FILE_APPEND);
  bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"الان ارسل رابط الكيبورد رقم 5"
]); 
  }
  if ($text =!"/start" and $mode == "link5" and $num==6) {
	          file_put_contents("p/$id/mode.txt", "str6");  
     file_put_contents("p/$id/key.php",'$link5 = "'.$text.'";', FILE_APPEND);
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"الان ارسل رابط الكيبورد رقم 5"
]); 
}
    if($text!="/start" and $mode=="str6" and $num==6){
        file_put_contents("p/$id/mode.txt", "link6");  
     file_put_contents("p/$id/key.php",'
     $str6 = "'.$text.'";', FILE_APPEND);
  bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"الان ارسل رابط الكيبورد رقم 6"
]);
}
  if ($text =!"/start" and $mode == "link6" and $num==6) {
	          file_put_contents("p/$id/mode.txt", "null");  
     file_put_contents("p/$id/key.php",'$link6 = "'.$text.'";', FILE_APPEND);
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"الان انتظر"
]); 
  $str = str_shuffle('emndndsis198373');
$md5 = md5($str);
$put = 'bot("answerInlineQuery",[
        "inline_query_id"=>$update->inline_query->id,    
        "results" => json_encode([[
            "type"=>"article",
            "id"=>base64_encode(rand(5,555)),
            "title"=>"مشاركة منشورك",
         "input_message_content"=>["parse_mode"=>"HTML","message_text"=>"$head"],
            "reply_markup"=>["inline_keyboard"=>[
                [["text"=>"$str1","url"=>"$link1"]],
[["text"=>"$str2","url"=>"$link2"]],
[["text"=>"$str3","url"=>"$link3"]],
[["text"=>"$str4","url"=>"$link4"]],
[["text"=>"$str5","url"=>"$link5"]],
[["text"=>"$str6","url"=>"$link6"]],
             ]]
        ]])
    ]);';
file_put_contents("p/$id/key.php", "\n$put" ,FILE_APPEND);  
$get = file_get_contents("p/$id/key.php"); 
file_put_contents("p/#$md5.php", "$get", FILE_APPEND); 
include "p/$id/key.php";
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"$head",
'reply_markup'=>json_encode([
'inline_keyboard'=>[ 
[['text'=>"$str1", 'url'=>"$link1"]],
[['text'=>"$str2", 'url'=>"$link2"]],
[["text"=>"$str3","url"=>"$link3"]],
[["text"=>"$str4","url"=>"$link4"]],
[["text"=>"$str5","url"=>"$link5"]],
[["text"=>"$str5","url"=>"$link5"]],
[["text"=>"$str6","url"=>"$link6"]],
[['text'=>"مشاركه منشورك 💭", 'switch_inline_query'=>"#$md5"]]
]
]) 
]);    
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"#$md5"
]); 
}
}