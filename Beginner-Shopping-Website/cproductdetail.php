<?php session_start();?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>商品介紹</title>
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
#updateb {
    position: absolute;
    left: 663px;
    top: 530px;
    width: 296px;
    height: 49px;
    background-color: rgba(202,140,112,0.80);
    color: #F7F5EF;
    font-family: "新蒂甜甜圈";
    font-size: xx-large;
    border-radius: 10px;
}
#updatep {
    position: absolute;
    left: 504px;
    top: 185px;
    width: 618px;
    height: 449px;
    background-color: rgba(0,0,0,0.63);
    font-family: "新蒂甜甜圈";
    font-size: xx-large;
    line-height: 90px;
    padding-left: 25px;
    border-radius: 5px;
    color: #F0E5E1;
    border: medium solid #000000;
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
    line-height: 25px;
}
#container {
    min-height: 100%;
}
#updatep {
    position: absolute;
    left: 503px;
    top: 152px;
    width: 618px;
    height: 509px;
    background-color: rgba(0,0,0,0.63);
    font-family: "新蒂甜甜圈";
    font-size: xx-large;
    line-height: 90px;
    padding-left: 25px;
    border-radius: 5px;
    color: #F0E5E1;
    border: medium solid #000000;
}
#backb {
    position: absolute;
    left: 663px;
    top: 530px;
    width: 296px;
    height: 49px;
    background-color: rgba(202,140,112,0.80);
    color: #F7F5EF;
    font-family: "新蒂甜甜圈";
    font-size: xx-large;
    border-radius: 10px;
}
</style>
</head>

<body>	
	<div id="container">
<div id="logo"> <img src="購物網站美化相關/網站logo(4).png" alt="" width="382" height="189" />   
</div>
		<div id="product">
		<?php 			
		$host="localhost";
		$account="root";
		$password="";
		$name="shopping";
		$db_link=mysqli_connect($host,$account,$password,$name);
	 
		$query= "SELECT pron,pic,inv,price,intro FROM product WHERE proid ='{$_POST['proid']}'";
		$result=mysqli_query($db_link,$query);
		
			if ($result) 
			{
				$row = mysqli_fetch_assoc($result);
				$pron = $row['pron'];
				$intro = $row['intro'];
				$inv = $row['inv'];
				$price = $row['price'];
				$pic = $row['pic'];?>			
			  <table width="60%" border="1" style=" margin: auto;  position: relative;">
			  <tbody>
				<tr>
				  <td width="367" height="276" align="center"><?php echo '<input type="image" src="'.$pic.'" width="200" height="176"/><br/><br/>';?></td>
				  <td width="300"><?php
					  		echo'商品名稱：'. $pron.'<br>';
					  		echo'商品介紹：'. $intro.'<br>';
							echo'庫存數量：'. $inv.'<br>';
							echo"商品售價：". $price.'<br>';?>
					<form action="cart.php" method="post">						
					<?php echo"購買數量："?>
					<input type="hidden" name="proid" value="<?php echo $_POST['proid']?>">
					<input type="number" name="buynum" value="" min="0" max="<?=$inv?>" step="1" required>			  
					<input type="submit" neme="cart" value="加 入 購 物 車">
					</form></td>
				</tr>				
			  </tbody>
			</table>
			<?php }
			if(isset($_SESSION['id']))
			{?>
				<form action="customer.php" method="post">
				  <input type="submit" name="backb" id="backb" value="返 回 首 頁" >
				</form>
			<?php }
			else
			{?>
				<form action="index.php" method="post">
				  <input type="submit" name="backb" id="backb" value="返 回 首 頁" >
				</form>
			<?php }?>
	</div>				
</body>
</html>