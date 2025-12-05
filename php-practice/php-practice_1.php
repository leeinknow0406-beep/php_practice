<?php
// Q1 変数と文字列
$name = '加賀谷';
echo "私の名前は「 $name 」です。";

// Q2 四則演算
$num=4*5;
var_dump($num);

$num/=2;
var_dump($num);

// Q3 日付操作
date_default_timezone_set('Asia/Tokyo');

echo "現在の時刻は、".date ("Y年m月d日 H時i分s秒")."です。";


// Q4 条件分岐-1 if文
$device='mac';
if($device=='windows'){
    echo"使用OSは、windowsです。";
}
if($device=='mac'){
    echo"使用OSは、macです。";
}else{
    echo"どちらでもありません。";
}
// Q5 条件分岐-2 三項演算子
$age=18;
$message=($age>=18)?'成人です。':'未成年です。';
echo $message;

// Q6 配列
$chiho=["東京都","神奈川県","埼玉県","栃木県","千葉県","茨城県","群馬県"];

$t=$chiho[3];
$f=$chiho[4];

echo$t."と".$f."は関東地方の都道府県です。";

// Q7 連想配列-1
$array=[
    "東京都"=>"新宿区",
    "神奈川県"=>"横浜市",
    "千葉県"=>"千葉市",
    "埼玉県"=>"さいたま市",
    "栃木県"=>"宇都宮市",
    "茨城県"=>"前橋市",
    "群馬県"=>"水戸市"
];
foreach ($array as $k){
    echo $k . "\n";
}

// Q8 連想配列-2
$kanto=[
    "東京都"=>"新宿区",
    "神奈川県"=>"横浜市",
    "千葉県"=>"千葉市",
    "埼玉県"=>"さいたま市",
    "栃木県"=>"宇都宮市",
    "茨城県"=>"前橋市",
    "群馬県"=>"水戸市"
];
foreach ($kanto as $k=>$city)
$city="埼玉県";

if (isset($kanto[$city])){
    echo $city."の県庁所在地は、".$kanto[$city]."です。";
} 

// Q9 連想配列-3
$kanto=[
    "東京都"=>"新宿区",
    "神奈川県"=>"横浜市",
    "千葉県"=>"千葉市",
    "埼玉県"=>"さいたま市",
    "栃木県"=>"宇都宮市",
    "茨城県"=>"前橋市",
    "群馬県"=>"水戸市",
];

$kanto+=[
     "愛知県"=>"名古屋市",
     "大阪府"=>"大阪市"
    ];

$k=["東京都","神奈川県","千葉県","埼玉県","栃木県","茨城県","群馬県"];
foreach ($kanto as $city=>$c){
    if(in_array($city,$k)){
        echo $city."の県庁所在地は、".$c."です。\n";
    }else{
        echo $city."は関東地方ではありません。\n";
    }
}


// Q10 関数-1
function hello($name) {
    return $name . "さん、こんにちは。";
}

echo hello("金谷");
echo"\n";
echo hello("安藤");

// Q11 関数-2
function calcTaxInPrice($price){
    return $price*1.1;
}

$price=1000;

$taxInPrice=calcTaxInPrice($price);

echo $price."円の商品の税込価格は".$taxInPrice."円です。";

// Q12 関数とif文
function distinguishNum($num) {
    if ($num%2==0) {
        return $num . "は偶数です。";
    } else {
        return $num . "は奇数です。";
    }
}

echo distinguishNum(11) . "\n";   
echo distinguishNum(24) . "\n";  

// Q13 関数とswitch文
function evaluateGrade($grade) {
    switch ($grade) {
        case "A" :
        case "B":
            return "合格です。";
        case "C":
            return "合格ですが追加課題があります。";
        case "D":
            return "不合格です。";
        default:
            return "判定不明です。講師に問い合わせてください。";
    }
}

echo evaluateGrade("A") . "\n";
echo evaluateGrade("E") . "\n";

?>