<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php include "../script.php" ?>

</head>

<body>


    <div class="wrap company_wrap event">     


    	<?php include $path."common/header.php" ?>

    	<?php include $path."common/fixed_nav.php" ?>

    	<?php include $path."common/navbox.php" ?>


		<!-- container -->
		<div class="container">

			<div class="sub_topbanner">
				<div class="banner">
					<p class="sub">About Us</p>
					<p class="tit">이사부소개</p>
				</div>
				<div class="breadcrumb_box inner2">			
					<div class="breadcrumb">
						<a href="<?php echo $path ?>index.php" class="home"></a>
						<span class="bar"></span>
						<div class="catebox">
							<button type="button" class="catetit cate_btn">
								<span class="txt">이사부소개</span>
								<span class="arrow"></span>
							</button>
							<div class="popup cate_popup">
								<div class="linkbox">
									<a href="<?php echo $path ?>company/about.php" class="link on">이사부소개</a>
									<a href="<?php echo $path ?>cruise/cruise1.php" class="link">상품안내</a>
									<a href="<?php echo $path ?>location/location.php" class="link">승선장소</a>
									<a href="<?php echo $path ?>guide/information.php" class="link">이용안내</a>
									<a href="<?php echo $path ?>community/notice.php" class="link">커뮤니티</a>
									<a href="<?php echo $path ?>reservation/list.php" class="link">예약하기</a>
									<a href="<?php echo $path ?>mypage/bookings.php" class="link">마이페이지</a>
								</div>
							</div>
						</div>
						<span class="bar"></span>
						<div class="catebox">
							<button type="button" class="catetit cate_btn">
								<span class="txt">새해 해돋이</span>
								<span class="arrow"></span>
							</button>
							<div class="popup cate_popup">
								<div class="linkbox">
									<a href="<?php echo $path ?>company/about.php" class="link">이사부소개</a>
									<a href="<?php echo $path ?>company/certification.php" class="link">인증현황</a>
									<a href="<?php echo $path ?>company/event.php" class="link on">새해 해돋이</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			
			<section class="sub_section even_sec">
				<div class="inner2">
					<div class="sub_titbox">
						<p class="s_txt1">NEW YEAR EVENT</p>
						<p class="s_txt2">바다 위에서 맞이하는 새해 첫날</p>
						<p class="s_txt3">
							이사부크루즈와 함께 특별한 새해를 시작해 보세요
						</p>
					</div>
					<div class="contbox">
						<div class="banner">
							<img src="<?php echo $path ?>img/event_img1.jpg" alt="" class="img">
							<img src="<?php echo $path ?>img/event_img2.jpg" alt="" class="img">
							<img src="<?php echo $path ?>img/event_img3.jpg" alt="" class="img">
						</div>
						<div class="m_morebox">
							<a href="<?php echo $path ?>reservation/list.php" class="m_more typeA">
								<span class="txt">크루즈 예약하기</span>
								<span class="arrow"></span>
							</a>
						</div>
					</div>
				</div>
			</section>
        </div>


    	<?php include $path."common/mob_nav.php" ?> <!-- 모바일 노출 -->

    	<?php include $path."common/footer.php" ?>

		
    </div>


    <!-- JS -->
    <script src="<?php echo $path ?>js/common.js"></script>
	<script>	
		$(".header .h_nav > li").eq(0).addClass("active")
	</script>


</body>

</html>