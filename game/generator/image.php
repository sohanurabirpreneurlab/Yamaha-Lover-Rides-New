<?php


$im = $_GET['imn'];
if($_GET['input'] < 5){
    $int = (int)$_GET['input'];
}
if ($_GET['input']>1){
    $more_text = null;
    for ($i=2; $i<=$_GET['input']; ++$i){
        $text_id  = "text".$i;
        $more_text .= "|".$_GET[$text_id];
    }
    $img = "$im.jpeg,".$_GET['text1'].$more_text;
}else{
    $img = "$im.jpeg,".$_GET['text1'];
}

$memeimg = "https://play.gamehobe.com/memegenerator/forchatbot/index.php?data=".$img;


?>
<!DOCTYPE html>
<html>
<head>

    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta property="og:image:width" content="1200" />
    <meta property="og:image:height" content="630" />
    <meta property="og:image" content=<?php echo $memeimg; ?> />
    <meta property="og:url" content="https://xho.to/atmg" />
    <meta property="og:description" content="Generate your Meme and Share with your friends!"/>

    <title>Airtel Meme Generator</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.0.3/css/font-awesome.css" rel="stylesheet" />
    <link href="asset/css/custom.css" rel="stylesheet" />


    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script type="text/javascript" src="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>


    <style>
        body {
            /*background: url('https://play.gamehobe.com/memegenerator/forchatbot/index.php?data=< ?= $img?>') no-repeat;*/
            /*background-size: cover, 100%;*/
        }
        .start-btn {
            width: 90%;
            border: 1px solid rgba(43, 43, 43, 0);
            margin-top: 383px;
        }
        .btn_grad {
            background: #fff;
            color: red;
        }
        .popup_modal {
            background: url('https://play.gamehobe.com/memegenerator/forchatbot/index.php?data=<?= $img?>');
            height: 500px;
            background-repeat:no-repeat;
            background-size:contain;
            background-position:center;
            border: none;
        }
        .mt_start_btn {
            margin-top: 18rem;
        }
        .mt_btn {
            /*margin-top: 23rem;*/
            border: 1px solid #ffd83c;
            margin-bottom: 5px;
            /*padding: 10px;*/
            padding: 10px 0px 10px 0px;
            border-radius: 10px;
        }

        .modal-dialog {
            min-height: calc(100vh - 60px);
            display: flex;
            flex-direction: column;
            justify-content: center;
            overflow: auto;
        }
        .btn-grad button {
            margin-left: -10px;
        }
        .start-btn2 {
            width: 90%;
            margin-left: -10px;
            border: 1px solid rgba(43, 43, 43, 0);
            margin-top: 467px;
        }

        @media screen and (min-width: 320px) and (max-width: 991px) {
            body {
                background-size: 500px 800px;
            }
            .popup_modal {
                background-size: 100% 511px;
            }
            .mt_btn {
                /*margin-top: 20.6rem;*/
            }
            .mt_btn1 {
                margin-top: 22.0rem;
            }
            .mob_mlr {
                margin-left: 0;
                margin-right: 0;
            }
            .popup_modal {
                height: 500px;
                width: 100%;
            }
            .btn-grad button {
                margin-left: -15px;
            }
            .start-btn2 {
                width: 177px!important;
                margin-left: -10px!important;
            }
            .popup_modal {
                background: url('https://play.gamehobe.com/memegenerator/forchatbot/index.php?data=<?= $img?>');
                height: 500px;
                background-repeat:no-repeat;
                background-size:contain;
                background-position:center;
            }
        }
    </style>
</head>
<body>
<!-- Modal -->
<div class="back-img">
    <div class="modal d-block" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content popup_modal">
                <div class="modal-body">
                    <div class="row mob_mlr">
                        <div class="col-md-5 mx-auto text-center p-0 mt-3 mb-2">
                            <form action="" method="GET">
                                <div class="form-row mt-2 text-center">
                                    <div class="col-12 col-md-12 text-center">
                                        <a href="https://www.facebook.com/sharer/sharer.php?app_id=407743059925242&u=https://play.gamehobe.com/memegenerator/forchatbot/fbshare.php?info=<?php echo $memeimg;?>" class="btn btn-grad btn_grad start-btn">Share on Facebook</a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">

</script>

</body>
</html>
