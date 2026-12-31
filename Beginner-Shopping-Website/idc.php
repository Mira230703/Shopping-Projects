<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>個人檔案</title>
<style type="text/css">
body {
    background-image: url(background.jpg);
}
#logo {
    width: 378px;
    height: 186px;
    padding-left: auto;
    padding-right: auto;
    margin-bottom: 25px;
    margin-top: -20px;
}
#header #cart {
    font-family: "新蒂甜甜圈";
    font-size: xx-large;
    text-align: justify;
    width: 163px;
    color: #687477;
    position: absolute;
    left: 462px;
    top: 64px;
}
#header #login {
    font-family: "新蒂甜甜圈";
    font-size: xx-large;
    width: 192px;
    color: #687477;
    text-align: center;
    border-radius: 10px;
    position: absolute;
    left: 1214px;
    top: 68px;
    height: 38px;
}
#header #history {
    font-family: "新蒂甜甜圈";
    font-size: xx-large;
    width: 186px;
    color: #687477;
    text-align: center;
    border-radius: 10px;
    position: absolute;
    left: 855px;
    top: 64px;
}
#container {
    width: 1500px;
}
#container #content {
    font-family: "新蒂甜甜圈";
    font-size: xx-large;
    position: absolute;
    left: 537px;
    top: 150px;
    line-height: 60px;
    width: 482px;
    height: 533px;
}
#container #bottom {
    background-color: #E2C2B3;
    font-family: "微軟正黑體";
    color: #687477;
    height: 35px;
    clear: both;
    position: absolute;
    width: 1520px;
    top: 771px;
    left: -1px;
    font-weight: bolder;
    font-size: large;
    padding-top: 10px;
    text-indent: 50px;
    border-top: medium double #F5EBE6;
}
#container #c {
    color: #F7F3F5;
    font-family: "微軟正黑體";
    font-weight: bolder;
    font-size: large;
    position: absolute;
    left: 1396px;
    top: 784px;
    width: 64px;
}
a {
    font-family: "新蒂甜甜圈";
    color: #F7F3F5;
}
a:link {
    text-decoration: none;
    color: #687477;
}
a:visited {
    text-decoration: none;
    color: #687477;
}
a:hover {
    text-decoration: none;
}
a:active {
    text-decoration: none;
}
#container form #content {
    background-color: #E8CEC2;
    padding-left: 25px;
    border-radius: 15px;
    padding-top: 20px;
}
#change {
    position: absolute;
    left: 597px;
    top: 605px;
    width: 91px;
    height: 38px;
    background-color: #CA8C70;
    color: #F7F5EF;
    font-family: "新蒂甜甜圈";
    font-size: large;
    border-radius: 10px;
}
#logout {
    position: absolute;
    left: 890px;
    top: 605px;
    width: 91px;
    height: 38px;
    background-color: #CA8C70;
    color: #F7F5EF;
    font-family: "新蒂甜甜圈";
    font-size: large;
    border-radius: 10px;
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
	
	if(isset($_SESSION['id']))
	{
		$query= "SELECT NAME,PASSWORD,SEX,PHONE,MAIL FROM member WHERE ID = '{$_SESSION['id']}'";
		$result=mysqli_query($db_link,$query);
		
		if ($result) 
		{
			$row = mysqli_fetch_assoc($result);
			$dn = $row['NAME'];
			$dpa = $row['PASSWORD'];
			$ds = $row['SEX'];
			$dph = $row['PHONE'];
			$dm = $row['MAIL'];			
		}	
	}
	else
	{
		echo '<script>self.location.href="login.php" ;</script>';
	}
	
	if(isset($_POST['nc']))
	{
		$name = $_POST['name'];
		$sex = $_POST['sex'];
		$phone = $_POST['phone'];
		$password = $_POST['password'];
		$passwordc = $_POST['passwordc'];
		$mail = $_POST['mail'];
		
		if($password==$dpa&&$name==$dn&&$phone==$dph&&$mail==$dm)
		{
			echo '<script>alert("您未修改任何資料");</script>';
			echo '<script>self.location.href="idc.php" ;</script>';
		}
		else
		{
			if($password!=$dpa)
			{	
				if($password!=$passwordc)
				{
					echo '<script>alert("密碼與確認密碼不相同！");</script>';
					echo '<script>self.location.href="idc.php" ;</script>';
				}
				else
				{
					$query1="UPDATE member SET NAME='$name', SEX='$sex', PASSWORD='$password'WHERE ID = '{$_SESSION['id']}'";
					$result=mysqli_query($db_link,$query1);
				}
				if(strlen($phone)<10)
				{
					echo '<script>alert("手機號碼請輸入10碼");</script>';
					echo '<script>self.location.href="idc.php" ;</script>';
				}
				elseif(!preg_match('/^09([0-9]{8})$/',$phone))
				{
					echo '<script>alert("手機必須是09開頭");</script>';
					echo '<script>self.location.href="idc.php" ;</script>';
				}
				else
				{
					$query1="UPDATE member SET NAME='$name', SEX='$sex', PASSWORD='$password', PHONE='$phone' WHERE ID = '{$_SESSION['id']}'";
					$result=mysqli_query($db_link,$query1);
				}

				if(!preg_match('/^[a-zA-Z0-9._-]+@gmail\.com|[a-zA-Z0-9._-]+@yahoo\.com$/',$mail))
				{
					echo '<script>alert("請輸入正確的gmail信箱格式或正確的Yahoo信箱格式");</script>';
					echo '<script>self.location.href="idc.php" ;</script>';
				}
				else
				{
					$query1="UPDATE member SET NAME='$name', SEX='$sex', PASSWORD='$password', PHONE='$phone', MAIL='$mail' WHERE ID = '{$_SESSION['id']}'";
					$result=mysqli_query($db_link,$query1);	
					echo '<script>alert("更新成功");</script>';
					echo '<script>self.location.href="idc.php" ;</script>';
				}		
			}
			elseif(isset($passwordc))
			{
				echo '<script>alert("未修改密碼");</script>';
				echo '<script>self.location.href="idc.php" ;</script>';
			}	
		}
	}
	
	if(isset($_POST['logout']))
	{		
		require_once 'logout.php';
		clearSession();
		echo '<script>self.location.href="index.php" ;</script>';
	}
?>
<div id="container"> 
<div id="header">
<div id="logo"> <img src="購物網站美化相關/網站logo(4).png" alt="" width="382" height="189" usemap="#Map"/>
  <map name="Map">
    <area shape="rect" coords="14,14,352,163" href="customer.php">
  </map>
</div>
  <div id="cart"> 購物車</div>
  <div id="history"><a href="sent-order.php">購物紀錄</a></div>
  <div id="login"> <?php echo $_SESSION['id'];?></div>		  
</div>
<form action="" method="post">
  <div id="content"> 帳號：<?php echo $_SESSION['id'];?> <br/>
    名稱：
    <input type="text" name="name" value="<?php echo $dn?>" size="35" minlength="5" maxlength="10">
    <br/>
    密碼：<input type="password" name="password" size="37" maxlength="15" value="<?php echo $dpa;?>">  
  <br/>
	確認密碼：<input type="password" name="passwordc" size="26" maxlength="15" >
  <br/>
    性別：
  <input type="radio" name="sex" value="B" <?php if(isset($ds)){if($ds=='B'){echo "checked";}else{echo"disabled";}}?>/>
  <label for="sex">男</label>
  <input type="radio" name="sex" value="G" <?php if(isset($ds)){if($ds=='G'){echo "checked";}else{echo"disabled";}}?>/>
  <label for="sex">女</label>
  <br/>
    手機：
  <input type="text" name="phone" value="<?php echo $dph ?>" pattern="[0-9]*" size="35" minlength="10" maxlength="10">
  <br/>
    E-mail：
  <input type="text" name="mail" value="<?php echo $dm?>" size="35" minlength="15" maxlength="30">
  <br/>
  </div>
  <input type="submit" name="nc" id="change" value="更 改" >
</form>
	<form action="" method="post" >
	<input type="submit" name="logout" id="logout" value="登 出">
	</form>
<div id="bottom"> 聯絡我們：<a href="https://www.instagram.com/">IG</a> / <a href="mailto:11133227@mail.chihlee.edu.tw">E-mail</a> </div>
<div id="c">
	  &copy;微甜
	</div>
</div>
</body>
</html>