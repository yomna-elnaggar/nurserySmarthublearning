<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>
      	body{
          font-family: 'cairo';
          direction: rtl;
          font-size: 14px;
          line-height: 1.6;
      	}

        :root {
            --color-main: #00B4D3;
            --color-white: #FFF;
            --font-size: 14px;
            --line-height: 1.5;
        }

        .contract-container {
            background: #fff;
            padding: 2rem;
            max-width: 900px;
            margin: auto;
            box-shadow: 0 0 10px #ccc;
        }
        .container-content {
            display: flex;
            justify-content: space-between;
        }
        .container-content .title {
            text-align: center;
            color: #00B4D3;
            margin-bottom: 2rem;
        }
        .contract-line-row-center h3{
            color: #00B4D3;
        }
        .lists h4{
            color: #00B4D3;
            margin-bottom: 1rem;
        }
        .signatures h4{
            color: #00B4D3;
            margin-bottom: 1rem;
        }
    </style>
</head>

<body>

    <div class="contract-container">
        <div class="container-content">
          <div class="logos">
                <img src="{{ public_path('imagesPDF/smartLogo.png') }}" alt="Logo" style="width: 80px; height: auto; margin-left: 1rem;">
                <img src="{{ public_path('imagesPDF/muLogo.png') }}" alt="Logo" style="width: 80px; height: auto;">
            </div>
            <div class="title">
                <h2>(عقد تقديم خدمات تطبيق SmartHub)</h2>
            </div>
            
        </div>
        <div class="contract-line">بتاريخ {{ $contract->date }} تم الاتفاق بين:</div>
        <div class="contract-line"><strong>الطرف الأول:</strong> شركة مالتي إيرن لتصميم وإنتاج البرامج والتطبيقات ونظم المعلومات، سجل تجاري رقم (15666)، ومقرها العاشر من رمضان - مول الدوحة.</div>
        <div class="contract-line-two"><strong>الطرف الثاني:</strong> السيد: {{ $contract->client_name }} <span style="margin-right: 18rem;">مدير حضانة:</span> {{ $nursery->name }} <br><span>رقم قومي:</span> {{ $contract->client_nid }}</div>
        <div class="contract-line-row-center" style="text-align: center;"><h3>فقد اتفق الطرفان على ما يلي:</h3></div>
        <div class="lists listOne">
            <h4>البند الأول - الخدمات:</h4>
            <ul>
                <li>يقوم الطرف الأول بتقديم خدمة إدارة الحضانات ومتابعة الأطفال عبر التطبيق.</li>
            </ul>
        </div>
        <div class="lists listTwo">
            <h4>البند الثاني - الالتزامات:</h4>
            <ul>
                <li>الحفاظ على سرية البيانات</li>
                <li>الالتزام بالقوانين</li>
                <li>تقديم بيانات صحيحة</li>
            </ul>
        </div>
        <div class="lists listThree">
            <h4>البند الثاني - الرسوم:</h4>
            <ul>
                <li>
                    يلزم الطرف الثاني بدفع:{{ $contract->fee }} <span>جنيه شهريا عن كل طفل, عبر الحسابات:</span><br>
                    <span>البنك الأهلي (446317159302990202 جنيه / 4463161593029901012 دولار)</span><br>
                    <span>فودافون كاش:0102920905</span>
                </li>
            </ul>
        </div>
        <div class="lists listFour">
            <h4>البند الرابع - مدة العقد:</h4>
            <ul>
                <li>تبدأ من {{ $contract->start_date }} <span style="margin-right:12rem;">وتنتهي في {{ $contract->end_date }}</span>  قابلة للتجديد</li>
            </ul>
        </div>
        <div class="lists listFive">
            <h4>البند الخامس - الدعم الفني:</h4>
            <ul>
                <li>عبر واتساب 0102920905 و البريد الالكتروني multiurun@gmail.com</li>
            </ul>
        </div>
        <div class="lists listSix">
            <h4>البند السادس - إنهاء العقد:</h4>
            <ul>
                <li>للطرف الأول حق إنهاء العقد فوراً عند مخالفة أي بند أو تأخر السداد.</li>
            </ul>
        </div>
        <div class="contract-line-row-center" style="text-align: center;"><h3>حرر من نسختين بيد كل طرف:</h3></div>
        <div class="signatures" style="display: flex; justify-content: space-around;">
            <div class="signature">
                <h4>الطرف الأول</h4>
                <p>شركة مالتي ايرن</p>
            </div>
            <div class="signature">
                <h4>الطرف الثاني</h4>
                <p>{{ $contract->signature ?? '' }}</p>
            </div>
        </div>
    </div>


















</body>

</html>