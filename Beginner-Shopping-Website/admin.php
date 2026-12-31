<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>首頁</title>
<style type="text/css">
body {
    background-image: url(background.jpg);
}
#logo {
    width: 378px;
    height: 186px;
    padding-left: auto;
    padding-right: auto;
    margin-left: auto;
    margin-right: auto;
    margin-bottom: 25px;
    margin-top: -20px;
}
#container {
    width: 1500px;
}
#bottom {
    background-color: #E2C2B3;
    font-family: "微軟正黑體";
    color: #F7F3F5;
    height: 35px;
    clear: both;
    position: absolute;
    width: 1512px;
    top: 771px;
    left: -5px;
    font-weight: bolder;
    font-size: large;
    padding-top: 10px;
    text-indent: 50px;
    border-top: medium double #F5EBE6;
}
    
a {
    font-family: "微軟正黑體";
    color: #F7F3F5;
}
a:link {
    text-decoration: none;
}
a:visited {
    text-decoration: none;
    color: #F7F3F5;
}
a:hover {
    text-decoration: none;
}
a:active {
    text-decoration: none;
}
#container #user {
    position: absolute;
    left: 197px;
    top: 518px;
}
#bottom #c {
    color: #F7F3F5;
    font-family: "微軟正黑體";
    font-weight: bolder;
    font-size: large;
    position: absolute;
    left: 1359px;
    top: 10px;
    width: 113px;
}
#container #logout #logoutw {
    font-family: "新蒂甜甜圈";
    font-size: 50px;
    width: 163px;
    color: #687477;
    text-align: center;
    border-radius: 10px;
    position: absolute;
    left: 162px;
    top: 33px;
    background-color: rgba(255,188,160,0.00);
}
#container #logout {
    position: absolute;
    left: 889px;
    top: 529px;
}
#container #user #userw {
    font-family: "新蒂甜甜圈";
    font-size: 50px;
    width: 303px;
    color: #687477;
    text-align: center;
    border-radius: 10px;
    position: absolute;
    left: 173px;
    top: 45px;
	background-color: rgba(255,188,160,0.00);
}
#container #order {
    position: absolute;
    left: 196px;
    top: 242px;
}
#container #order #orderw {
    font-family: "新蒂甜甜圈";
    font-size: 50px;
    width: 326px;
    color: #687477;
    text-align: center;
    border-radius: 10px;
    position: absolute;
    left: 173px;
    top: 36px;
	background-color: rgba(255,188,160,0.00);
}
#container #dessert {
    position: absolute;
    left: 884px;
    top: 234px;
}
#container #dessert #dessertw {
    font-family: "新蒂甜甜圈";
    font-size: 50px;
    width: 326px;
    color: #687477;
    text-align: center;
    border-radius: 10px;
    position: absolute;
    left: 166px;
    top: 44px;
	background-color: rgba(255,188,160,0.00);
}
</style>
</head>

<body>
<div id="header">
<div id="logo"> <img src="購物網站美化相關/網站logo(4).png" alt="" width="382" height="189" usemap="#Map"/>
  <map name="Map">
    <area shape="rect" coords="14,14,352,163" href="admin.php">
  </map>
</div>
</div>	
<div id="container"> 
<form action="ordermanage.php" method="post">
  <div id="order"><img src="購物網站美化相關/order.png" width="150" height="140" alt=""/>
  	<input type="submit" name="orderw" id="orderw" value="訂 單 管 理">
  </div>
</form>	
<form action="product.php" method="post">
  <div id="dessert"><img src="購物網站美化相關/dessert.png" width="150" height="150" alt=""/>
  	<input type="submit" name="dessertw" id="dessertw" value="商 品 管 理">
  </div>
</form>
<form action="" method="post">
  <div id="user"><img src="購物網站美化相關/user.png" width="150" height="150" alt=""/>
  <input type="submit" name="userw" id="userw" value="客 戶 管 理">
  </div>
</form>
<form action="" method="post">
  <div id="logout"><img src="購物網站美化相關/exit.png" width="130" height="140" alt=""/>
  <input type="submit" name="logoutw" id="logoutw" value="登 出">
  </div>
</form>	
</div>
<div id="bottom">
	聯絡我們：<a href="https://www.instagram.com/">IG</a> / <a href="mailto:11133227@mail.chihlee.edu.tw">E-mail</a>
  <div id="c">
	  &copy;微甜
  </div>
</div>
<?php	
	if(isset($_POST['dessertw']))
	{
		echo '<script>self.location.href="product.php" ;</script>';
	}
	
	if(isset($_POST['logoutw']))
	{
		require_once 'logout.php';
		clearSession();
		echo '<script>self.location.href="index.php" ;</script>';
	}	
?>
</body>
</html>