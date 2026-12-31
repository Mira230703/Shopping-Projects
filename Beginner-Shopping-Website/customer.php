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
#header #cart {
    font-family: "新蒂甜甜圈";
    font-size: xx-large;
    text-align: justify;
    color: #687477;
    width: 163px;
    padding-left: 150px;
}
#header #login {
    font-family: "新蒂甜甜圈";
    font-size: xx-large;
    width: 192px;
    color: #687477;
    text-align: center;
    border-radius: 10px;
    position: absolute;
    left: 1200px;
    top: 207px;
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
    left: 660px;
    top: 201px;
}
#container {
    width: 1500px;
    min-height:calc(100%-250px-35px);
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
#product {
    height: 230px;
    box-sizing: border-box;
    display: block;
    visibility: visible;
    padding-top: 0px;
    width: 100%;
    font-family: "微軟正黑體";
    font-size: large;
    line-height: 23px;
    margin-top: 50px;
}
a:active {
    text-decoration: none;
}
</style>
</head>

<body>
	<?php 
	session_start();
	?>
<div id="container"> 
<div id="header">
<div id="logo"> <img src="購物網站美化相關/網站logo(4).png" alt="" width="382" height="189" usemap="#Map"/>
  <map name="Map">
    <area shape="rect" coords="14,14,352,163" href="customer.php">
  </map>
</div>
  <div id="cart"><a href="cart.php"> 購物車</a></div>
  <div id="history"><a href="sent-order.php">購物紀錄</a></div>
  <div id="login"><a href="idc.php"><?php echo $_SESSION['id'];?></a></div>		  
</div>
		<div id="product">
		<?php 	
		$host="localhost";
		$account="root";
		$password="";
		$name="shopping";
		$db_link=mysqli_connect($host,$account,$password,$name);
	 
		$query= "SELECT * FROM product";
		$result=mysqli_query($db_link,$query);
		
		while($row = mysqli_fetch_assoc($result))
		{
			if($row['state']=='U')
			{?>
				<table width="60%" border="1" style=" margin: auto;  position: relative;">
			  	<tbody>
				<tr>
				<td width="367" height="176" align="center">				
				<form action="cproductdetail.php" method="post">
				<input type="hidden" name="proid" value=<?php echo $row['proid']?>>					  
		 		<a href="productdetail.php"><?php echo '<input type="image" src="'.$row['pic'].'" width="200" height="176"/><br/><br/>';?></a></form></td>
				<td width="300"><?php echo'商品名稱：'. $row['pron'].'<br>';
									  echo'庫存數量：'. $row['inv'].'<br>';
									  echo"商品售價：". $row['price'].'<br>';?></td>					
				</tr>				
			    </tbody>
				</table>			
	<?php	}
		}
	?></div>
</div>	
</body>
</html>