<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>商品管理</title>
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
    left: 858px;
    top: 68px;
    width: 197px;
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
    line-height: 23px;
}
#container {
    min-height: 100%;
}
#backb {
    position: absolute;
    left: 556px;
    top: 68px;
    width: 197px;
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
<div id="logo"> <img src="購物網站美化相關/網站logo(4).png" alt="" width="382" height="189" usemap="#Map"/>
  <map name="Map">
    <area shape="rect" coords="14,14,352,163" href="admin.php">
  </map>  
</div>
<?php
	session_start();?>
		<div id="product">
		<?php 	
		$host="localhost";
		$account="root";
		$password="";
		$name="shopping";
		$db_link=mysqli_connect($host,$account,$password,$name);
	 
		$query= "SELECT * FROM product";
		$result=mysqli_query($db_link,$query);?>	 	
	 	
<?php   while($row = mysqli_fetch_assoc($result))
		{
			if($row['state']=='U')
			{
				$state="下 架";
			}
			elseif($row['state']=='O')
			{
				$state="上 架";
			}
			
			?>	  <table width="60%" border="1" style=" margin: auto;  position: relative;">
			  <tbody>
				<tr>
				  <td width="367" height="176" align="center">				
					  	<form action="productdetail.php" method="post">
					  <input type="hidden" name="proid" value=<?php echo $row['proid']?>>					  
		 				<a href="productdetail.php"><?php echo '<input type="image" src="'.$row['pic'].'" width="200" height="176"/><br/><br/>';?></a></form></td>
				  <td width="300"><?php echo'商品名稱：'. $row['pron'].'<br>';
							echo'庫存數量：'. $row['inv'].'<br>';
							echo"商品售價：". $row['price'].'<br>';?></td>
				  <td>	
					<form action="changepro.php" method="get">	
					<input type="hidden" name="proid" value=<?php echo $row['proid']?>>
					 <input type="submit" style="border：none;background: none; font-family: '微軟正黑體';
												 font-size:15px;font-weight: bold;"value="修 改" ></form>
					 <form action="" method="post"> 
					 <input type="hidden" name="proid" value=<?php echo $row['proid']?>>
					 <input type="submit" name="chstate" style="border：none;background: none; font-family: '微軟正黑體';font-size:15px;font-weight: bold;"value="<?php echo "$state"?>" ></form>
					 <form action="" method="post"> 
					 <input type="hidden" name="proid" value=<?php echo $row['proid']?>>
					 <input type="submit" name="delete" style="border：none;background: none; font-family: '微軟正黑體';font-size:15px;font-weight: bold;"value="刪 除" ></form>
				  </td>
				</tr>				
			  </tbody>
			</table>			
	<?php }		
	?></div>
		
<?php 	
	if(isset($_POST['chstate']))
	{
		$chs="SELECT state FROM product WHERE proid ='{$_POST['proid']}'";
		$chsresult=mysqli_query($db_link,$chs);
		$chsrow = mysqli_fetch_assoc($chsresult);
		$chstate=$chsrow['state'];
		if($chstate=="U")
		{
			$cs="UPDATE product SET state='O' WHERE proid ='{$_POST['proid']}'";
			$csresult=mysqli_query($db_link,$cs);
			echo '<script>self.location.href="product.php" ;</script>';
		}
		elseif($chstate=="O")
		{
			$cs="UPDATE product SET state='U' WHERE proid ='{$_POST['proid']}'";
			$csresult=mysqli_query($db_link,$cs);
			echo '<script>self.location.href="product.php" ;</script>';
		}
	}
	if(isset($_POST['delete']))
	{
		$delpro="DELETE FROM product WHERE proid ='{$_POST['proid']}'";			
		$delresult=mysqli_query($db_link,$delpro);	
		echo '<script>self.location.href="product.php" ;</script>';
	}
	if(isset($_POST['updateb']))
	 {
		echo '<script>self.location.href="productmanage.php" ;</script>';
	 }?>
<form action="admin.php" method="post">
  <input type="submit" name="backb" id="backb" value="返 回 首 頁">
</form>
<form action="" method="post">
  <input type="submit" name="updateb" id="updateb" value="上 傳 商 品">
</form>
</div>
</body>
</html>