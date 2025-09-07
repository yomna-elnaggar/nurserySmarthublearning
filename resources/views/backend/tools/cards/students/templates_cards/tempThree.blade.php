
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    
    
    <style>
        /* @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@200..1000&family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap'); */
        
        @font-face {
            font-family: 'CustomFont';
            src: url('../public/fonts/Cairo.ttf');
        }


        .imgDiv {
            position: absolute;
        }
        .img{
            width: 185px;
            height:290px;
            margin-left:-2.1rem; 
            margin-top: -1.8rem;
        }
        .div{
            font-family: 'CustomFont', sans-serif;
            position: absolute;
            z-index: 9999;
            top: 1rem;
            text-align: justify;
            margin-left: -10px;
            width: 100%;
            
        }
        .div h2{text-align: center;font-size: 18px;font-weight: 500; color: #001a4e;}
        .div ul, .div ul span{list-style: none;color: #3f3f3f !important;font-weight: 600;}
        .div ul li{font-size: 10px;color: #001a4e;margin-left: -1rem; line-height: 1.5rem}
        .div .logo {position: relative;top: -1rem;left: 42%;}
        .div .logo img{width: 25px;height: 25px;border-radius: 50%;}
    </style>
</head>

<body>
    <div>
        <a>
            <div class="imgDiv">
                <img src="../public/cards/card_three.jpg" class="img" alt="">
            </div>
            
            <div class="div">
                <div class="logo">
                    <img src="{{$logo}}" alt="">
                </div>
                <div>
                    <h2 style="color:{{$fontColor}}; font-size:{{$fontSizeName +2}}px">
                        {{ $student }}
                        
                    </h2>
                    <hr style="border: 1px solid #999999;width: 100%;border-radius: 10px;">

                    <ul>
                        <li><span style="font-size:{{$fontSizeBody}}px;">Classroom: {{ $classroom }}</span></li>
                        <li><span style="font-size:{{$fontSizeBody}}px;">Blood Group: {{ $bloodGroup }}</span></li>
                        <li><span style="font-size:{{$fontSizeBody}}px;">Birthday:{{ $date }}</span></li>
                    </ul>
                </div>
            </div>
        </a>
    </div>
</body>

</html>


