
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
        .imgDiv{position: absolute;margin-left: 1rem}
        .content{position: relative;}
        .section_middle{
            width: 400px;
            text-align: center;
            /* background-color: red; */
            position: absolute;
            top: 48%; 
            left: 22%;
            color: #272727;  
        }
        .section_middle .nameStudent{
            font-family: Arial, Helvetica, sans-serif;
            font-size: 22px;
        }
        .sectionClassroom{
            position: absolute;
            width: 300px;
            /* background-color: red; */
            text-align: center;
            top: 62%; 
            left: 29%;
        }
        .sectionClassroom span{
            font-family: Arial, Helvetica, sans-serif;
            font-size: 14px;
            color: #272727;  
        }
        .sectionDate {
            position: absolute;
            width: 100px;
            /* background-color: red; */
            text-align: center;
            top: 78%;
            left: 24%;
            color: #272727;   
        }
        .sectionDate span{
            font-family: Arial, Helvetica, sans-serif;
            font-size:13px;
        }
        .sectionSignature{
            position: absolute;
            width: 150px;
            /* background-color: red; */
            text-align: center;
            top: 78%;
            left: 58%;
            color: #272727; 
        }
        .sectionSignature span {
            font-family: Arial, Helvetica, sans-serif;
            font-size:12px;
        }
        .content .logo {position: relative;top: 12px;left: 80%;}
        .content .logo img{width: 50px;height: 50px;border-radius: 50%;}
    </style>
</head>

<body>
    <div>
        <a>
            <div class="imgDiv">
                <img src="../public/certificate/certificate_one.jpg" width="700px" class="img" alt="">
            </div>
            <div class="content">
                <div class="logo">
                    <img src="{{$logo}}" alt="">
                </div>
                <div class="section_middle">
                    <h2 class="nameStudent">{{$student}}</h2>
                </div>
                <div class="sectionClassroom">
                    <span>Classroom: {{$classroom}}</span>
                </div>
                <div class="sectionDate">
                    <span class="sdate">{{$date}}</span>
                </div>
                <div class="sectionSignature">
                    <span>{{$signature}}</span>
                </div>
            </div>
            

            
        </a>
        
    </div>
</body>

</html>


