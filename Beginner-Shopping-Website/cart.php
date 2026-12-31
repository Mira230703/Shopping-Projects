<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>購物車</title>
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
    width: 100%;
    font-family: "微軟正黑體";
    font-size: large;
    line-height: 23px;
    margin-top: 50px;
	position: absolute;
	top: 40%;
}
a:active {
    text-decoration: none;
}
#noneproduct {
    font-family: "新蒂甜甜圈";
    color: #5A8594;
    text-align: center;
    font-size: 45px;
    padding-top: 80px;
}
#cartd {
    font-family: "微軟正黑體";
    font-weight: bold;
    line-height: 25px;
}
#deleteb{
    font-family: "微軟正黑體";
    font-weight: bolder;
    font-size: large;
    background-color: rgba(247,242,217,0.80);
    border-radius: 5px;
    top: 50%;
}
#sentob{
    font-family: "微軟正黑體";
    font-weight: bolder;
    font-size: x-large;
    background-color: rgba(247,242,217,0.80);
    border-radius: 10px;
    position: absolute;
    left: 691px;
    top: 251px;
}
#container #loca {
    position: absolute;
    left: 694px;
    top: 260px;
}
#container #wadd {
    position: absolute;
    left: 583px;
    top: 290px;
    font-family: "微軟正黑體";
    font-weight: bolder;
    font-size: x-large;
    line-height: normal;
}
#changeb{
	font-family: "微軟正黑體";
    font-weight: bolder;
    font-size: large;
    background-color: rgba(247,242,217,0.80);
    border-radius: 5px;
    top: 50%;
}	
#color {
    color: rgba(238,114,114,1.00);
    font-family: "微軟正黑體";
    font-weight: bolder;
    font-size: 20px;
}
</style>
</head>

<body>
<?php 
	session_start();
	
	if(isset($_SESSION['id']))
	{	
		$host="localhost";
		$account="root";
		$password="";
		$name="shopping";
		$db_link=mysqli_connect($host,$account,$password,$name);

		$con="SELECT cid FROM cart WHERE cid = '{$_SESSION['id']}'";
		$conresult=mysqli_query($db_link,$con);
		$conrow=mysqli_fetch_assoc($conresult);		
		
		if($conrow!==null)
		{
			$cid=$conrow['cid'];			
   		}?>	
		<div id="header">
		<div id="logo"> <img src="購物網站美化相關/網站logo(4).png" alt="" width="382" height="189" usemap="#Map"/>
		  <map name="Map">
			<area shape="rect" coords="14,14,352,163" href="customer.php">
		  </map>
		</div>
		  <div id="cart"> 購物車</div>
		  <div id="history"><a href="sent-order.php">購物紀錄</a></div>
		  <div id="login"><a href="idc.php"><?php echo $_SESSION['id'];?></a></div>		  
		</div>	
<div id="container">
	<?php		
	 	if(isset($_POST['buynum']))
		{	
			$chpro= "SELECT * FROM product WHERE proid='{$_POST['proid']}'";//判斷商品狀態
			$chproresult=mysqli_query($db_link,$chpro);
			$chprow=mysqli_fetch_assoc($chproresult);
			$se="SELECT proid FROM cart WHERE cid = '{$_SESSION['id']}'AND proid='{$_POST['proid']}'";
			$seresult=mysqli_query($db_link,$se);
			$serow = mysqli_fetch_assoc($seresult);			
			//判斷proid存不存在
			if($serow!==null)
			{
				if($chprow['state']=='U')
				{
					$seproid=$serow['proid'];
					$obn="SELECT buynum FROM cart WHERE cid = '{$_SESSION['id']}' AND proid='{$seproid}'";
					$obnr=mysqli_query($db_link,$obn);
					$obrow = mysqli_fetch_assoc($obnr);
					$obbn=$obrow['buynum'];//原購買數量
					$oinv="SELECT inv FROM product WHERE proid='{$seproid}'";
					$oinvr=mysqli_query($db_link,$oinv);
					$oinvrow = mysqli_fetch_assoc($oinvr);
					$ooinv=$oinvrow['inv'];//原庫存

					$nbn=$obbn+$_POST['buynum'];//更新後購買數量
					if($nbn>$ooinv)
					{
						echo '<script>alert("超過庫存數量了！");</script>';	
						echo '<script>self.location.href="customer.php";</script>';
					}
					else
					{
						$query1="UPDATE cart SET buynum='$nbn' WHERE cid = '{$_SESSION['id']}' AND proid='{$seproid}'";			
						$result1=mysqli_query($db_link,$query1);
						echo '<script>alert("商品成功加入購物車！");</script>';	
						echo '<script>self.location.href="customer.php";</script>';
					}
				}
				else
				{
					$pn=$chprow['pron'];
					echo '<script>alert("'.$pn.'已下架,請選擇其他商品！");</script>';
					echo '<script>self.location.href="customer.php" ;</script>';
				}
			}
			else//第一次加入商品
			{
				if($chprow['state']=='U')
				{
					$cartdb="INSERT INTO cart(cid,proid,buynum) VALUES('{$_SESSION['id']}','{$_POST['proid']}','{$_POST['buynum']}')";            
					$result=mysqli_query($db_link,$cartdb);	
					echo '<script>alert("商品成功加入購物車！");</script>';	
					echo '<script>self.location.href="customer.php";</script>';	
				}
				else
				{
					$pn=$chprow['pron'];
					echo '<script>alert("'.$pn.'已下架,請選擇其他商品！");</script>';
					echo '<script>self.location.href="customer.php" ;</script>';
				}
			}
		}
		elseif(isset($cid))
		{
			$atotal=0;
			$bn="SELECT buynum,proid FROM cart WHERE cid = '{$_SESSION['id']}'";
            $bnresult=mysqli_query($db_link,$bn);?>
			<form action="" method="post">
			<input type="submit" name="sentord" id="sentob" value="確 認 訂 單">
			</form>
  	<?php 	while ($bnrow = mysqli_fetch_assoc($bnresult))
          	{							
          		$proid= $bnrow['proid'];
                $buynum= $bnrow['buynum'];
                $pdetail="SELECT pron,pic,price,inv,state FROM product WHERE proid = '{$proid}'";
                $presult=mysqli_query($db_link,$pdetail);

                if($presult)
                {
                    $prow = mysqli_fetch_assoc($presult);
                    $pic= $prow['pic'];
                    $pron=$prow['pron'];
                    $price=$prow['price'];
					$state=$prow['state'];
                    $inv=$prow['inv'];
                }
                if(isset($buynum))
                {
                    $total=$buynum*$price;
                }				
				$atotal+=$total?>
				<div id="product">		 
                <table width="60%" border="1" style=" margin: auto;  position: relative;">
				<tbody>
				<tr>							
				<td width="367" height="276" align="center"><?php echo '<input type="image" src="'.$pic.'" 
						  width="200" height="176"/><br/><br/>';?></td>
				<td width="300"><?php echo'商品名稱：'. $pron.'<br>';
                   					  echo"商品售價：". $price.'<br>';
									  if($state=="O")
									  {?>
										<div id="color">  商品狀態：已 下 架</br></div>
								<?php }?>                                                
                <form action="" method="post"><?php echo"購買數量："?>				
                <input type="number" name="bbuynum" value="<?php echo $buynum?>" min="1" max="<?php echo $inv ?>" required></br>
				  			    <?php echo"小計：".$total;?></td>	
				<td width="300">				
				<input type="hidden" name="pproid" value="<?php echo $proid?>">
                <input type="submit" name="delete" value="移 除" id="deleteb">
				<input type="submit" name="change" value="更 改" id="changeb"></form></td>
	 <?php }?>
				</tr>
				<tr><td colspan="3"><?php echo "總計：".$atotal?></td></tr>
				</tbody>
				</table>
				</div>
		  <?php if(isset($_POST['change']))
				{
					$chpro= "SELECT * FROM product WHERE proid='{$_POST['pproid']}'";//判斷商品狀態
					$chproresult=mysqli_query($db_link,$chpro);
					$chprow=mysqli_fetch_assoc($chproresult);
					if($chprow['state']=='U')
					{
						echo $_POST['bbuynum'];
						$upbn=$_POST['bbuynum'];
						$upquery="UPDATE cart SET buynum='$upbn' WHERE cid = '{$_SESSION['id']}'
								  AND proid='{$_POST['pproid']}'";		
						$upresult=mysqli_query($db_link,$upquery);	
						echo '<script>self.location.href="cart.php" ;</script>';
					}
					else
					{
						$pn=$chprow['pron'];
						echo '<script>alert("'.$pn.'已下架,請選擇其他商品！");</script>';
						echo '<script>self.location.href="cart.php" ;</script>';
					}					
				}
		 		if(isset($_POST['sentord']))
				{					
					$chsent="SELECT proid FROM cart WHERE cid = '{$_SESSION['id']}'";//判斷購物車裡有哪些商品
					$chsentresult=mysqli_query($db_link,$chsent);
					while($chsentrow = mysqli_fetch_assoc($chsentresult))
					{						
						$chsepid= $chsentrow['proid'];						
						$chpro= "SELECT * FROM product WHERE proid='{$chsepid}'";//判斷商品狀態
						$chproresult=mysqli_query($db_link,$chpro);
						$chprow=mysqli_fetch_assoc($chproresult);
						if($chprow['state']=='U')
						{?>
							<form action="sent-order.php" method="post"><div id="wadd">
							請 輸 入 地 址 ：<input type="text" name="address" value="" pattern="^([\u4e00-\u9fa5]*)市([\u4e00-\u9fa5]*)區([\u4e00-\u9fa5]*)路([0-9]*)號([1-9]*)樓$" required>
							<input type="hidden" name="atotal" value="<?php echo $atotal?>">
							<input type="submit" name="toseor" value="提 交">
							</div></form>
				  <?php }
						else
						{
							$pn=$chprow['pron'];
							echo '<script>alert("'.$pn.'已下架,請選擇其他商品！");</script>';
							echo '<script>self.location.href="cart.php" ;</script>';
						}
					}
				}
  		}
		else
		{?>
			<div id="noneproduct">
			<?php echo "尚未有任何商品，先去逛逛吧！";?>
		 	</div>
  <?php }		
		if(isset($_POST['delete']))
		{			
			$delpid=$_POST['pproid'];
			$query2="DELETE FROM cart WHERE proid ='{$delpid}' AND cid = '{$_SESSION['id']}'";			
			$result2=mysqli_query($db_link,$query2);			
			echo '<script>self.location.href="cart.php" ;</script>';	
		}
	}
	else
	{
		echo '<script>alert("尚未登入，請先登入");</script>';
		echo '<script>self.location.href="login.php";</script>';
	}
	?>
</div>
</body>
</html>