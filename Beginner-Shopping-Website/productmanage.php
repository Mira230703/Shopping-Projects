<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>上傳商品</title>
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
#bottom {
    background-color: #E2C2B3;
    height: 35px;
    clear: both;
    position: absolute;
    width: 1520px;
    top: 771px;
    left: -1px;
    padding-top: 10px;
    border-top: medium double #F5EBE6;
}
#updateb {
    position: absolute;
    left: 677px;
    top: 698px;
    width: 292px;
    height: 49px;
    background-color: rgba(202,140,112,0.80);
    color: #F7F5EF;
    font-family: "新蒂甜甜圈";
    font-size: xx-large;
    border-radius: 10px;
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
#updatep #update {
    position: absolute;
    left: 299px;
    top: 471px;
    border-radius: 5px;
    font-family: "微軟正黑體";
    font-size: large;
    font-weight: bold;
}
</style>
</head>
<body>
<div id="logo"> <img src="購物網站美化相關/網站logo(4).png" alt="" width="382" height="189" usemap="#Map"/>
  <map name="Map">
    <area shape="rect" coords="14,14,352,163" href="admin.php">
  </map>  
</div>

<form action="" method="post">
  <input type="submit" name="backb" id="updateb" value="返 回 商 品 總 覽" >
</form>
<div id="bottom">
</div>
	<?php 
	if(isset($_POST['backb']))
	{
		echo '<script>self.location.href="product.php" ;</script>';
	}?>
	<form action="" method="post" enctype="multipart/form-data">
		<div id="updatep"> 
			上 傳 商 品 圖 片：			
			<input name="pic" type="file" id="one" accept="image/*" value="">
			<br/>
			商 品 名 稱：
			<input type="text" name="name" value="" size="20" minlength="1" maxlength="15">
			<br/>
			商 品 介 紹：
			<textarea name="introduce" value="" rows="5" cols="20" size="20" minlength="1" maxlength="100">
			</textarea>
			<br/>
			商 品 價 格：
			<input type="number" name="price" value="" size="35" min=1 max=1000 required>
			<br/>
			商 品 數 量：
			<input type="number" name="num" value="" size="35" min=1 max=300 required>
			<input type="submit" name="update" id="update" value="上 傳">
		</div>
	</form>
	<?php	
		$host="localhost";
		$account="root";
		$password="";
		$name="shopping";
		$db_link=mysqli_connect($host,$account,$password,$name);
		$image=array("image/jpeg","image/jpg","image/gif","image/png");
	
		if(isset($_SESSION['id']))
		{
			$query= "SELECT pron,intro,price,inv FROM product WHERE ID = '{$_SESSION['id']}'";
			$result=mysqli_query($db_link,$query);

			if ($result) 
			{
				$row = mysqli_fetch_assoc($result);
				$pron = $row['pron'];
				$intro = $row['intro'];
				$price = $row['price'];
				$inv = $row['inv'];			
			}	
		}
	
		if(isset($_POST['update']))
		{	
			$pron = $_POST['name'];
			$intro = $_POST['introduce'];
			$price = $_POST['price'];
			$inv = $_POST['num'];	
			
			if(in_array($_FILES["pic"]["type"], $image))
			{
				$original=$_FILES["pic"]["name"];
				$ext=pathinfo($original,PATHINFO_EXTENSION);
				$n=1;
				$new=$original;
				while(file_exists("upload/" . $new))
				{
					$new=$n."_".pathinfo($original,PATHINFO_FILENAME).".".$ext;
					$n++;
				}	
				if(($_FILES["pic"]["size"]/1024/1024)>5)
				{
					echo"檔案名稱：".$_FILES["pic"]["name"]."<br/>";
					echo"檔案大小不能超過5MB呦！";		
				}
				else
				{
					$path="upload/".$new;
					move_uploaded_file($_FILES["pic"]["tmp_name"],$path);
					$query1="INSERT INTO product(pron,intro,price,inv,pic)
					VALUES('$pron','$intro','$price','$inv','$path')";
					$result=mysqli_query($db_link,$query1);
					echo '<script>alert("商品成功上傳");</script>';
					echo '<script>self.location.href="product.php" ;</script>';
				}			
			}
			else
			{			
				echo"檔案名稱：".$_FILES["pic"]["name"]."<br/>";
				echo"請勿上傳非jpg/jpeg/png或gif的檔案"."<br/>";			 		
			}	
		}
	?>		
</body>
</html>