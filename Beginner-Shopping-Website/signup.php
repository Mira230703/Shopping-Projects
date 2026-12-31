<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>註冊</title>
<style type="text/css">
body {
    background-image: url(background.jpg);
}
#back {
    background-color: #E2C2B3;
    position: absolute;
    left: 301px;
    top: 22px;
    width: 935px;
    height: 670px;
    border-radius: 30px;
}
#back #sign {
    position: absolute;
    color: #7A878A;
    font-family: "新蒂甜甜圈";
    font-size: 50px;
    left: 328px;
    top: 17px;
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
    left: 172px;
    top: 113px;
}
#back #eid {
    position: absolute;
    width: 331px;
    left: 433px;
    top: 115px;
}
#back #name {
    position: absolute;
    color: #000000;
    font-family: "新蒂甜甜圈";
    font-size: xx-large;
    left: 171px;
    top: 207px;
}
#back #ename {
    position: absolute;
    width: 331px;
    left: 432px;
    top: 207px;
}
#back #phone {
    position: absolute;
    color: #000000;
    font-family: "新蒂甜甜圈";
    font-size: xx-large;
    left: 169px;
    top: 302px;
}
#back #ep {
    position: absolute;
    width: 331px;
    left: 432px;
    top: 302px;
}
	
#back #password {
    position: absolute;
    color: #000000;
    font-family: "新蒂甜甜圈";
    font-size: xx-large;
    left: 171px;
    top: 391px;
}
#back #epw {
    position: absolute;
    left: 434px;
    top: 392px;
    width: 330px;
}
#back #check {
    position: absolute;
    color: #000000;
    font-family: "新蒂甜甜圈";
    font-size: xx-large;
    left: 175px;
    top: 489px;
}
#back #ec {
    position: absolute;
    width: 331px;
    left: 433px;
    top: 492px;
}
#back #signb {
    position: absolute;
    color: #F7F5EF;
    font-family: "新蒂甜甜圈";
    font-size: xx-large;
    width: 136px;
    text-align: center;
    left: 399px;
    top: 586px;
    background-color: #CA8C70;
    height: 47px;
    border-radius: 20px;
}
#back #log {
    position: absolute;
    color: #F7F5EF;
    font-family: "新蒂甜甜圈";
    font-size: large;
    text-align: center;
    left: 554px;
    top: 618px;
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
    top: -8px;
    width: 307px;
    height: 115px;
}
#signup{
	 background-color:rgba(247,243,245,0.50);
	 width: 331px; 
	 height: 37px;
	 border-radius: 50px; 
	 font-family: "微軟正黑體";  
	 font-size: large;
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
<div id="logo"><img src="購物網站美化相關/網站logo(4).png" width="321" height="112" alt="" usemap="#Map"/>
	<map name="Map">
		<area shape="rect" coords="14,14,352,163" href="index.php">
	  </map>	
</div>
<div id="back">
	<div id="sign"> 註 冊 </div>
	<form action="" method="post">
  <div id="id">帳 號 ：</div>
  <div id="eid">
 	<input type="text" name="id" size="25" maxlength="15" id="signup"value="<?php echo isset($_POST['id']) ? $_POST['id'] : ''; ?>" required>
  </div>
  <div id="name">名 稱 ：</div>
  <div id="ename">
	<input type="text" name="name" size="25" maxlength="10" id="signup"value="<?php echo isset($_POST['name']) ? $_POST['name'] : ''; ?>"required>
  </div>
  <div id="phone">手 機 ：</div>
  <div id="ep">
	  <input type="text" name="phone" pattern="[0-9]*" size="25" maxlength="10" id="signup" 
			 value="<?php echo isset($_POST['phone']) ? $_POST['phone'] : ''; ?>" required></div>
  <div id="password">密 碼 ：</div>
  <div id="epw">
	  <input type="password" name="password" size="25" maxlength="15" id="signup"
			 value="<?php echo isset($_POST['password']) ? $_POST['password'] : ''; ?>"required>
  </div>
  <div id="check">確 認 密 碼 ：</div>
  <div id="ec">
	<input type="password" name="check" size="25" maxlength="15" id="signup"	
				 value="<?php echo isset($_POST['check']) ? $_POST['check'] : ''; ?>"required>
  </div>	
    <input type="submit" name="signup" id="signb" value="註 冊">
	</form>	
    <div id="log"><a href="login.php">有 帳 號 了 ，登 入</a></div>
</div>
	
	<?php	
	if(isset($_POST['signup']))
	{		
		$password = $_POST['password'];
		$check = $_POST['check'];
		$id = $_POST['id'];
		$name = $_POST['name'];
		$phone=$_POST['phone'];
		
		if(strlen($id)<3 || preg_match('/[\p{Han}]/u', $id))
		{
			echo '<script>alert("帳號請輸入至少3個字元且不能使用中文");</script>';
			$_POST['id']="";
		}
		elseif(strlen($name)<5)
		{			
			echo '<script>alert("名稱請輸入至少5個字元");</script>';
			$_POST['name']="";
		}
		elseif(strlen($phone)<10)
		{			
			echo '<script>alert("手機號碼請輸入10碼");</script>';
			$_POST['phone']="";
		}
		elseif(!preg_match('/^09([0-9]{8})$/',$phone))
		{
			echo '<script>alert("手機必須是09開頭");</script>';
			$_POST['phone']="";
		}
		elseif(strlen($password)<5)
		{
			echo '<script>alert("密碼至少要5碼呦！");</script>';
			$_POST['password']="";
		}				
		elseif ($password != $check)
		{
			echo '<script>alert("輸入的密碼與確認密碼不同！");</script>';
			$_POST['check']="";
		}
		elseif($id==$password)
		{
			echo '<script>alert("密碼與帳號不能相同！");</script>';
			$_POST['password']="";
		}					
		else
		{			
			$idSQL = "select * from member where ID = '$id'";		
			$IDset = mysqli_query($db_link,$idSQL);
		
			if (mysqli_num_rows($IDset) == 1) 
			{
				echo '<script>alert("帳號已被使用，請使用其他帳號");</script>';
				$_POST['id']="";
			}
			else
			{
				if(preg_match('/^[a-z0-9]+@admin$/', $id))
				{
					$level=2;
				}
				else
				{
					$level=0;
				}
				$sql_query="INSERT INTO member(ID,NAME,PHONE,PASSWORD,level) VALUES
				('$id','$name','$phone','$password',$level)";
				$result=mysqli_query($db_link,$sql_query);
				echo '<script>alert("恭喜註冊成功，請登入");</script>';
				echo '<script>self.location.href="login.php";</script>';
			}			
		}}?>
</body>
</html>