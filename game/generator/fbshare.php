<?php  
if(isset($_GET['info'])){
    $memeimg = $_GET['info'];
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Airtel Meme Generator</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.0.3/css/font-awesome.css" rel="stylesheet" />

    <meta property="og:url" content="https://xho.to/atmg" />
    <meta property="og:title" content="Airtel Meme Generator" />
    <meta property="og:description" content="Generate your Meme and Share with your friends!"/>
    <meta property="og:image:width" content="1200" />
    <meta property="og:image:height" content="600" />
    <meta property="og:image" content="<?php echo $memeimg;?>" />
    

</head>
<center>
<div class="container" style="margin-bottom:5%">
<img src="<?php echo $memeimg;?>" style="margin:10px;"> <br><br>
<a href="https://www.messenger.com/t/186202548075080/?ref=memegeneratorx&messaging_source=source%3Apages%3Amessage_shortlink"><button class="btn btn-primary">Create your own Meme</button></a>
</div>
<center>

</html>
