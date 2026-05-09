<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    exit("Session expired");
}

$user_id = $_SESSION['user_id'];

$original_message = trim($_POST['message']);
$message = strtolower($original_message);

if($message == ""){
    exit();
}

$response_text = "";
$gif_output = "";
$gif_path = "";

/* CHECK IF USER ASKED FOR A SIGN */

if(
    str_contains($message, "how do i sign") ||
    str_contains($message, "show me sign") ||
    str_contains($message, "sign for")
){

    preg_match('/sign\s+(for\s+)?(.+)/', $message, $matches);

    if(isset($matches[2])){

        $word_original = trim($matches[2]);

        $word_clean = strtolower($word_original);
        $word_clean = str_replace("'", "", $word_clean);
        $word_clean = str_replace(" ", "_", $word_clean);

        $path = "signs/".$word_clean.".gif";

        if(file_exists($path)){

            $gif_output = "<img src='$path' style='max-width:100%;border-radius:10px;margin-top:10px;'><br>";
            $response_text = "Here is how you sign ".ucfirst($word_original).".";
            $gif_path = $path;

        }else{

            $response_text = "Sorry, I don't have that sign yet.";

        }
    }

}else{

    /* NORMAL CHATBOT */

    if(str_contains($message, "what is sign language")){
        $response_text = "Sign language is a visual language using hand gestures, facial expressions, and body movement to communicate.";
    }
    elseif(str_contains($message, "how are you")){
        $response_text = "I'm doing great! How can I help you today?";
    }
    elseif(str_contains($message, "hello")){
        $response_text = "Hello! How can I assist you?";
    }
    else{
        $response_text = "To see a sign GIF, type: How do I sign hello?";
    }

}

/* SAVE CHAT */

$stmt = $conn->prepare("INSERT INTO chat_history (user_id, message, gif_path) VALUES (?, ?, ?)");
$stmt->bind_param("iss", $user_id, $original_message, $gif_path);
$stmt->execute();

/* RETURN ONLY BOT MESSAGE */

echo "
<div class='message bot'>
  <div class='bubble'>

    <div class='gif-center'>
      $gif_output
    </div>

    <div class='text-audio-row'>
      <span>$response_text</span>

      <button class='audio-btn'
      onclick='speakText(" . json_encode($response_text) . ")'>
      🔊 Play Audio
      </button>
    </div>

  </div>
</div>
";
?>