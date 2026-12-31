<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>登入</title>
<style type="text/css">
body {
    background-image: url(background.jpg);
}
#back {
    background-color: #E2C2B3;
    position: absolute;
    left: 301px;
    top: 76px;
    width: 935px;
    height: 559px;
    border-radius: 30px;
}
#back #sign {
    position: absolute;
    color: #7A878A;
    font-family: "新蒂甜甜圈";
    font-size: 50px;
    left: 328px;
    top: 29px;
    background-color: rgba(195,166,160,0.50);
    width: 287px;
    text-align: center;
    border-radius: 50px;
}
#back #id {
    position: absolute;
    color: #000000;
    font-family: "新蒂甜甜圈";
    font-size: xx-large;
    left: 184px;
    top: 171px;
}
#back #password {
    position: absolute;
    color: #000000;
    font-family: "新蒂甜甜圈";
    font-size: xx-large;
    left: 184px;
    top: 344px;
}
#back #eid {
    position: absolute;
    width: 382px;
    left: 423px;
    top: 173px;
}
#back #epw {
    position: absolute;
    width: 382px;
    left: 422px;
    top: 346px;
}
#back #ec {
    position: absolute;
    width: 331px;
    left: 422px;
    top: 371px;
}
#back #loginb {
    position: absolute;
    color: #F7F5EF;
    font-family: "新蒂甜甜圈";
    font-size: xx-large;
    width: 136px;
    text-align: center;
    left: 409px;
    top: 473px;
    background-color: #CA8C70;
    height: 47px;
    border-radius: 20px;
}
#back #forget {
    position: absolute;
    color: #F7F5EF;
    font-family: "新蒂甜甜圈";
    font-size: large;
    text-align: center;
    left: 562px;
    top: 506px;
}
a:link {
    color: #F7F5EF;
    text-decoration: none;
}
a:visited {
    text-decoration: none;
    color: #F7F5EF;
}
a:hover {
    text-decoration: none;
}
a:active {
    text-decoration: none;
}
#logo {
    position: absolute;
    left: -5px;
    top: -9px;
    width: 307px;
    height: 115px;
}
</style>
</head>

<body>
	<?php	
	session_start();
	
	$host="localhost";
	$account="root";
	$password="";
	$name="shopping";
	$db_link=mysqli_connect($host,$account,$password,$name);	
?>
	<?php 
	if(isset($_POST['login']))
	{
		if(isset($_SESSION['id']))
		{
			if(preg_match('/^[a-z0-9]+@admin$/',$_SESSION['id']))
			{
				$admin=$_SESSION['id'];
			}
			else
			{
				$cus=$_SESSION['id'];
			}	
		}
			
		if(isset($cus))
		{
			echo '<script>alert("已經登入，請先登出");</script>';
			echo '<script>self.location.href="customer.php" ;</script>';
		}
		else
		{			
			$password = $_POST['password'];
			$id = $_POST['id'];	
			$query = "SELECT * FROM member WHERE ID = '$id' AND PASSWORD = '$password'";
			$result=mysqli_query($db_link,$query);


			if (mysqli_num_rows($result) == 1) 
			{			
				$_SESSION['logok']=true;
				$_SESSION['id']=$id;

				if(preg_match('/^[a-z0-9]+@admin$/',$id))
				{
					echo '<script>self.location.href="admin.php" ;</script>';	
				}
				else
				{
					echo '<script>self.location.href="customer.php" ;</script>';
				}
			}
			else
			{		
				echo '<script>alert("帳號或密碼錯誤，請檢查");</script>';
			}
		}		
	}

	?>			
<div id="logo"><img src="購物網站美化相關/網站logo(4).png" width="321" height="112" alt="" usemap="#Map"/>
	<map name="Map">
		<area shape="rect" coords="14,14,352,163" href="index.php">
	  </map>	
</div>
<div id="back">
	<form action="login.php" method="post">
  <div id="sign"> 登 入 </div>
	
  <div id="id">帳 號 ：</div>
  <div id="eid">
  	<input type="text" name="id" size="25" maxlength="15" style="background-color:rgba(247,243,245,0.50);
		   width: 331px; height: 37px; border-radius: 50px; font-family: "微軟正黑體";  font-size: large;
																									  " required>
  </div>
  <div id="password">密 碼 ：</div>
  <div id="epw">
		<input type="password" name="password" size="25" maxlength="15" style="background-color:rgba(247,243,245,0.50);
		   	   width: 331px; height: 37px; border-radius: 50px; font-family: "微軟正黑體";  font-size: large;
																									  " required>
  </div>
  		<input type="submit" name="login" id="loginb" value="登 入">
		</form>
    <div id="forget"><a href="signup.php">沒 有 帳 號 ，註 冊</a></div>
</div>
</body>
</html>