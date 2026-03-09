<?php

function askOpenAI($text){

include 'config.php';

$prompt = "
You are a food ordering parser.

User message:
$text

Extract food order.

Return ONLY JSON.

If user orders food:

{
 \"intent\":\"order\",
 \"items\":[
   {\"product\":\"nasi kuning\",\"qty\":2}
 ]
}

If user asks for menu:

{
 \"intent\":\"menu\"
}
";

$data = [
"model"=>"llama-3.1-8b-instant",
 "messages"=>[
  [
   "role"=>"system",
   "content"=>"You extract food orders and return ONLY JSON."
  ],
  [
   "role"=>"user",
   "content"=>$prompt
  ]
 ],
 "temperature"=>0
];

$ch = curl_init("https://api.groq.com/openai/v1/chat/completions");

curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
curl_setopt($ch,CURLOPT_POST,true);

curl_setopt($ch,CURLOPT_HTTPHEADER,[
 "Content-Type: application/json",
 "Authorization: Bearer ".$groqKey
]);

curl_setopt($ch,CURLOPT_POSTFIELDS,json_encode($data));

$response = curl_exec($ch);

if(curl_errno($ch)){
    file_put_contents("ai_error.log", curl_error($ch));
}

curl_close($ch);

file_put_contents("ai_raw.txt",$response);

if(!$response){
 return null;
}

$result = json_decode($response,true);

$content = $result["choices"][0]["message"]["content"] ?? "";

/* bersihkan markdown */
$content = preg_replace('/```json|```/', '', $content);
$content = trim($content);

/* ambil hanya JSON */
preg_match('/\{.*\}/s', $content, $match);

if(isset($match[0])){
 $content = $match[0];
}

$json = json_decode($content,true);

return $json;
}