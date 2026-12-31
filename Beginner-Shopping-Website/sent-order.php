<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>確認訂單</title>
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
    color: #EE5959;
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
#noneproduct {
    font-family: "新蒂甜甜圈";
    color: #5A8594;
    text-align: center;
    font-size: 45px;
    padding-top: 80px;
}
#order{
	height: 230px;
    box-sizing: border-box;
    display: block;
    visibility: visible;
    width: 100%;
    font-family: "微軟正黑體";
    font-size: large;
    line-height: 23px;
}
</style>
</head>

<body>
	<?php 
	session_start();
	?>
<div id="container"> 
<div id="content">
<?php
	if(isset($_SESSION['id']))																				//判斷有沒有登入
	{
		$host="localhost";
		$account="root";
		$password="";
		$name="shopping";
		$db_link=mysqli_connect($host,$account,$password,$name);
		
		$level= "SELECT level,state FROM member WHERE ID ='{$_SESSION['id']}'";
		$resultl=mysqli_query($db_link,$level);
		$rowl = mysqli_fetch_assoc($resultl);
		$level= $rowl ['level'];
		$chstate= $rowl ['state'];
			
		if($level==1||$level==2)
		{	
			echo '<script>alert("您為管理者，無法進入使用者介面！");</script>';	
			echo '<script>self.location.href="admin.php";</script>';
		}
		elseif($level==0)
		{	
			if($chstate=="b")
			{?>
				<div id="header">
				<div id="logo"> <img src="購物網站美化相關/網站logo(4).png" alt="" width="382" height="189" usemap="#Map"/>
				<map name="Map">
				<area shape="rect" coords="14,14,352,163" href="customer.php">
				</map>
				</div>
				<div id="cart"><a href="cart.php"> 購物車</a></div>
				<div id="history">購物紀錄</div>
				<div id="login"><a href="idc.php"><?php echo $_SESSION['id'];?></a></div>		  
				</div>	

		  <?php $con="SELECT cid FROM ordde WHERE cid = '{$_SESSION['id']}'";
				$conresult=mysqli_query($db_link,$con);
				$conrow=mysqli_fetch_assoc($conresult);
																									//判斷有沒有訂單紀錄
				if($conrow!==null)																	//有紀錄
				{
					$cid=$conrow['cid'];										
				}	

				if(isset($_POST['address'])) 
				{
					$atotal=$_POST['atotal'];
					$address=$_POST['address'];
					$oid=time();			

					$conc="SELECT proid,buynum FROM cart WHERE cid = '{$_SESSION['id']}'";
					$concresult=mysqli_query($db_link,$conc);
					$vv="";
					$ee="";
					$oo="";

					while($concrow=mysqli_fetch_assoc($concresult)) 
					{
						$oproid=$concrow['proid'];
						$obuynum=$concrow['buynum'];					
						$chpro= "SELECT * FROM product WHERE proid='{$oproid}'";//判斷商品狀態
						$chproresult=mysqli_query($db_link,$chpro);
						$chprow=mysqli_fetch_assoc($chproresult);
						if($chprow['state']=='U')
						{
							$npn="SELECT inv,pron,price FROM product WHERE proid = '{$oproid}'";
							$npnresult=mysqli_query($db_link,$npn);
							$cinvrow=mysqli_fetch_assoc($npnresult);
							$cinv=$cinvrow['inv'];
							$cpron=$cinvrow['pron'];
							$cprice=$cinvrow['price'];
							$obn="SELECT price FROM cart WHERE cid = '{$_SESSION['id']}' AND proid='{$oproid}'";
							$obnr=mysqli_query($db_link,$obn);
							$obrow = mysqli_fetch_assoc($obnr);
							$obprice=$obrow['price'];//原購買價格

							if($obuynum > $cinv) //庫存
							{					
								$vv=$vv.$cpron;
							} 
							elseif($obprice!=$cprice)//價格
							{	
								$ee=$ee.$cpron;																
							}
							else
							{	
								$writeo="INSERT INTO ordde(oid,proid,buynum,atotal,cid,address,state) 						
										 VALUES('$oid','$oproid','$obuynum','$atotal','{$_SESSION['id']}','$address','F')";// 寫入訂單
								$woresult=mysqli_query($db_link,$writeo);

								$dc="DELETE FROM cart WHERE cid = '{$_SESSION['id']}' AND proid = '{$oproid}'";			   // 清空購物車
								$dcresult=mysqli_query($db_link,$dc);

								$npinv=$cinv-$obuynum;
								$npn1="UPDATE product SET inv='$npinv' WHERE proid='{$oproid}'";						   // 更新庫存
								$npnresult1=mysqli_query($db_link,$npn1);	

								echo '<script>alert("成功下訂！");</script>';					
								echo '<script>self.location.href="sent-order.php";</script>';
							}
						}
						else//下架
						{
							$oo=$oo.$cpron;							
						}
					}
					if(isset($vv))
					{
						echo '<script>alert("商品 ' . $vv . ' 下單數量超出庫存數量");</script>';					  // 如果庫存不足，顯示警告並停止處理訂單
						echo '<script>self.location.href="cart.php";</script>';
						exit;
					}
					elseif(isset($ee))
					{
						echo '<script>alert("'.$ee.'價格變動！");</script>';
						$upprice="UPDATE cart SET price='$cprice' WHERE cid = '{$_SESSION['id']}' AND proid='{$oproid}'";
						$upriceresult=mysqli_query($db_link,$upprice);
						echo '<script>self.location.href="cart.php";</script>';
					}
					elseif(isset($oo))
					{
						echo '<script>alert("'.$oo.'已下架,請選擇其他商品！");</script>';
						$sodel="DELETE FROM cart WHERE proid ='{$oproid}'";
						$deresult=mysqli_query($db_link,$sodel);
						$pn=$chprow['pron'];
						echo '<script>self.location.href="cart.php" ;</script>';
					}
				}
				elseif(isset($cid))																					   //已經有訂單紀錄了
				{
					$other="SELECT oid,atotal,cid,address,state FROM ordde where cid='{$_SESSION['id']}'";						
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
							<div style=" margin: auto; margin-bottom: 1.5%; position: relative; text-align: center; 
										 font-family: '微軟正黑體';">	
							<h2>訂單編號：<?php echo $oid?></h2>
							<h2>地址：<?php echo $address?></h2>
							<h2>狀態：<?php if($state=="F"){echo "未出貨";}elseif($state=="T"){echo "已結單";}else{echo "訂單未成立";}?></h2>
							<h2>總計：<?php echo $atotal?></h2>
							<form action="" method="post">
							<input type="hidden" name="ooid" value="<?php echo $oid?>">
							<input type="hidden" name="adelete" value="cancel">
							<input type="submit" name="delete" value="刪 除"></form>
							</div>
							<?php 
							$checkoid = $oid;

							$showord="SELECT proid,buynum FROM ordde where cid='{$_SESSION['id']}' AND oid={$oid}";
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
								<td width="300">
									商品：<?php echo $showpna;?></br></br>
									購買數量：<?php echo $buynum;?></br></br>
									單價：<?php echo $showprice;?></td>
								</tr>
								</tbody>
								</table>
								</div><?php						
							}
						}
					}

					if(isset($_POST['adelete'])&&$_POST['adelete']=="cancel")
					{
						if($state=="F"||$state=="D")
						{
							$upoid=$_POST['ooid'];
							$user=$_SESSION['id'];

							$upoidd="SELECT * FROM ordde where cid='".$user."' AND oid='".$upoid."'";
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
							}
							$deleteord="DELETE FROM ordde WHERE oid ='{$upoid}' AND cid = '{$_SESSION['id']}'";			
							$deresult=mysqli_query($db_link,$deleteord);			
							echo '<script>self.location.href="sent-order.php" ;</script>';
						}
					}
					elseif(isset($_POST['adelete'])&&$_POST['adelete']=="cancel"&&$state=="T")
					{
						$upoid=$_POST['ooid'];
						$tdeleteord="DELETE FROM ordde WHERE oid ='{$upoid}' AND cid = '{$_SESSION['id']}'";			
						$deresult=mysqli_query($db_link,$tdeleteord);			
						echo '<script>self.location.href="sent-order.php" ;</script>';	
					}
				}
				else
				{?>
					<div id="noneproduct">
					<?php echo "尚無訂單紀錄！";?>
					</div>
		  <?php }
			}
			elseif($chstate=="u")
			{
				echo '<script>alert("您已被禁用！");</script>';	
				require_once 'logout.php';
				clearSession();
				echo '<script>self.location.href="index.php";</script>';
			}
		}
	}
	else																									  //沒有登入
	{
		echo '<script>alert("尚未登入，請先登入");</script>';
		echo '<script>self.location.href="login.php";</script>';
	}
?>	
</div>	
</div>	
</body>
</html>