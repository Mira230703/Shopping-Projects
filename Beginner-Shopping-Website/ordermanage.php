<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>訂單管理</title>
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
#backb {
    position: absolute;
    left: 694px;
    top: 82px;
    width: 197px;
    height: 49px;
    background-color: rgba(202,140,112,0.80);
    color: #F7F5EF;
    font-family: "新蒂甜甜圈";
    font-size: xx-large;
    border-radius: 10px;
}
#noneproduct {
    font-family: "新蒂甜甜圈";
    color: #5A8594;
    text-align: center;
    font-size: 45px;
    padding-top: 80px;
    margin-left: 5%;
}
#button{
    border-radius: 5px;
    font-family: "微軟正黑體";
    font-weight: bold;
    font-size: large;
}
</style>
</head>

<body>
<div id="container">
<div id="logo"> 
  <h5><img src="購物網站美化相關/網站logo(4).png" alt="" width="382" height="189" usemap="#Map"/>
    <map name="Map">
      <area shape="rect" coords="14,14,352,163" href="admin.php">
    </map>
  </h5>  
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
	 
	if(isset($_SESSION['id']))
	{		
		$level= "SELECT level FROM member WHERE ID ='{$_SESSION['id']}'";
		$resultl=mysqli_query($db_link,$level);
		$rowl = mysqli_fetch_assoc($resultl);
		$level= $rowl ['level'];
			
		if($level==0)
		{	
			echo '<script>alert("您為使用者，請勿進入管理者介面！");</script>';	
			echo '<script>self.location.href="customer.php";</script>';				
		}
		else
		{
			$query= "SELECT * FROM product";
			$result=mysqli_query($db_link,$query);?>

			<form action="admin.php" method="post">
			<input type="submit" name="backb" id="backb" value="返 回 首 頁">
			</form>
			</div>
			<?php
				$con="SELECT cid FROM ordde";
				$conresult=mysqli_query($db_link,$con);
				$conrow=mysqli_fetch_assoc($conresult);
																														//判斷有沒有訂單紀錄
				if($conrow!==null)																						//有紀錄
				{
					$cid=$conrow['cid'];										
				}	

				if(isset($cid))																					  		//已經有訂單紀錄了
				{
					$other="SELECT oid,atotal,cid,address,state FROM ordde ";						
					$otherresult=mysqli_query($db_link,$other);	
					$checkoid = null;
					while($otherrow = mysqli_fetch_assoc($otherresult))
					{
						$oid = $otherrow['oid'];
						$atotal=$otherrow['atotal'];
						$address=$otherrow['address'];
						$state=$otherrow['state'];
						if($oid !== $checkoid)
						{?>
							<table width="60%" border="1" style=" margin: auto;  position: relative; font-family: '微軟正黑體';">
							<tbody>
							<tr>
							<td width="367" height="240" align="center">
							<div style=" margin: auto; margin-bottom: 1.5%; position: relative; text-align: left; 
										 font-family: '微軟正黑體';">	
							<h2>訂單編號：<?php echo $oid?></h3>
							<h3>地址：<?php echo $address?></h3>
							<h3>狀態：<?php if($state=="F"){echo "未出貨";}elseif($state=="T"){echo "已結單";}else{echo "未成立";}?></h2>
							<h3>總計：<?php echo $atotal?></h3>	
							</td>						
							</div>
							<?php 
							$checkoid = $oid;				
							$showord="SELECT proid,buynum FROM ordde where oid={$oid}";
							$showresult=mysqli_query($db_link,$showord);
							mysqli_data_seek($showresult, 0);															//讓showresult重新開始執行，不會執行完一次就結束
							while($showrow = mysqli_fetch_assoc($showresult))
							{				   		
								$proid = $showrow['proid'];
								$buynum = $showrow['buynum'];
								$showpn="SELECT pron,price,pic,inv FROM product where proid='{$proid}'";
								$pnresult=mysqli_query($db_link,$showpn);
								$pnrow = mysqli_fetch_assoc($pnresult);
								$showpna=$pnrow['pron'];
								$showpic=$pnrow['pic'];
								$showprice=$pnrow['price'];
								$showinv=$pnrow['inv'];?>
								<div id="order" style="margin-bottom: 3%;">
								<table width="60%" border="1" style=" margin: auto;  position: relative; font-family: '微軟正黑體';">
								<tbody>
								<tr>						
								<td width="367" height="240" align="center">
								<?php echo '<input type="image" src="'.$showpic.'" width="200" height="176"/><br/><br/>';?>
								</td>
								<td width="367" height="240" align="center" style="font-family: '微軟正黑體'; font-weight: bold;
																				   font-size:25px ">
								商品：<?php echo $showpna;?></br></br>
								購買數量：<?php echo $buynum;?></br></br>
								單價：<?php echo $showprice;?>
								</td>
								<td width="300">
								<form action="" method="post">
								<input type="hidden" name="ooid" value="<?php echo $oid?>">
								<input type="hidden" name="adelete" value="cancel">
								<input type="submit" name="delete" value="刪 除" id="button"></form>
								<form action="" method="post">
								<input type="hidden" name="ooid" value="<?php echo $oid?>">	
								<input type="submit" name="shipment" value="出 貨" id="button"></form>	
								</td>
								</tr>
								</tbody>
								</table>
								</div><?php						
							}
						}
					}

					if(isset($_POST['adelete'])&&$_POST['adelete']=="cancel"&&$state=="F")
					{
						$upoid=$_POST['ooid'];

						$upoidd="SELECT * FROM ordde where oid='".$upoid."'";
						$upresult=mysqli_query($db_link,$upoidd);

						while($uprow = mysqli_fetch_assoc($upresult))
						{
							$upproid=$uprow['proid'];
							$upbuynum=$uprow['buynum'];			

							$dbproduct="SELECT inv FROM product where proid={$upproid}";
							$dbresult=mysqli_query($db_link,$dbproduct);				
							$dbrow = mysqli_fetch_assoc($dbresult);					
							$dbinv=$dbrow['inv'];
							$backinv=$upbuynum+$dbinv;								
							$back="UPDATE product SET inv='$backinv' WHERE proid='{$upproid}'";			
							$backresult1=mysqli_query($db_link,$back);
							$dlstate="DELETE FROM ordde WHERE oid ='{$_POST['ooid']}'";			
							$stateresult=mysqli_query($db_link,$dlstate);
						}
						echo '<script>self.location.href="ordermanage.php" ;</script>';				
					}
					elseif(isset($_POST['adelete'])&&$_POST['adelete']=="cancel"&&$state=="T")
					{
						$deleteord="DELETE FROM ordde WHERE oid ='{$_POST['ooid']}'";			
						$deresult=mysqli_query($db_link,$deleteord);			
						echo '<script>self.location.href="ordermanage.php" ;</script>';	
					}
					elseif(isset($_POST['shipment'])&&$state=="D")
					{
						echo '<script>alert("訂單未成立，請勿出貨！");</script>';	
						echo '<script>self.location.href="ordermanage.php.php" ;</script>';
					}

					if(isset($_POST['shipment']))
					{
						$ship="SELECT state FROM ordde where oid='{$_POST['ooid']}'";
						$shipresult=mysqli_query($db_link,$ship);
						$shiprow = mysqli_fetch_assoc($shipresult);				
						$shipstate=$shiprow['state'];
						$shipstate="T";

						$update="UPDATE ordde SET state='$shipstate' WHERE oid='{$_POST['ooid']}'";			
						$upresult1=mysqli_query($db_link,$update);	
						echo '<script>self.location.href="ordermanage.php";</script>';
					}
				}
				else
				{?>
					<div id="noneproduct">
					<?php echo "尚無訂單紀錄！";?>
					</div>
		  <?php }
		}			
	}
	else
	{
		echo '<script>alert("請先登入！");</script>';	
		echo '<script>self.location.href="login.php" ;</script>';
	}?>		
</body>
</html>