<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php include "../script.php" ?>

</head>

<body>


    <div class="wrap location_wrap">     


    	<?php include $path."common/header.php" ?>

    	<?php include $path."common/fixed_nav.php" ?>

    	<?php include $path."common/navbox.php" ?>


		<!-- container -->
		<div class="container">

			<div class="sub_topbanner">
				<div class="banner">
					<p class="sub">Boarding Location</p>
					<p class="tit">승선장소</p>
				</div>
				<div class="breadcrumb_box inner2">
					<div class="breadcrumb">
						<a href="<?php echo $path ?>index.php" class="home"></a>
						<span class="bar"></span>
						<div class="catebox">
							<button type="button" class="catetit cate_btn">
								<span class="txt">승선장소</span>
								<span class="arrow"></span>
							</button>
							<div class="popup cate_popup">
								<div class="linkbox">
									<a href="<?php echo $path ?>company/about.php" class="link">이사부소개</a>
									<a href="<?php echo $path ?>cruise/cruise1.php" class="link">상품안내</a>
									<a href="<?php echo $path ?>location/location.php" class="link on">승선장소</a>
									<a href="<?php echo $path ?>guide/information.php" class="link">이용안내</a>
									<a href="<?php echo $path ?>community/notice.php" class="link">커뮤니티</a>
									<a href="<?php echo $path ?>reservation/list.php" class="link">예약하기</a>
									<a href="<?php echo $path ?>mypage/bookings.php" class="link">마이페이지</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			
			<section id="location" class="sub_section loc_sec">
				<div class="inner2">
					<div class="sub_titbox">
						<p class="s_txt1">BOARDING LOCATION</p>
						<p class="s_txt2">이사부크루즈 승선장소</p>
					</div>
					<div class="map_box">
						<div class="txtbox">
							<p class="add">전라남도 여수시 돌산읍 돌산로 3617-18</p>
							<div class="infobox">
								<div class="item">
									<i class="ph-duotone ph-headset icon"></i>
									<span class="tit">고객센터</span>
									<span class="txt">1833-5880</span>
								</div>
								<div class="bar"></div>
								<div class="item">
									<i class="ph-duotone ph-phone-call icon"></i>
									<span class="tit">현장전화</span>
									<span class="txt">1588-0890</span>
								</div>
								<div class="bar"></div>
								<div class="item">
									<i class="ph-duotone ph-users-four icon"></i>
									<span class="tit">단체문의</span>
									<span class="txt">061-644-2000</span>
								</div>
							</div>
						</div>
						<div class="map">
							<iframe src="https://www.google.com/maps/embed?pb=!1m5!3m3!1m2!1s0x356dd92662ade315%3A0x848853334e1f26eb!2z7Jes7IiY7J207IKs67aA7YGs66Oo7KaI!5e0!3m2!1sko!2skr!4v1796836992287!5m2!1sko!2skr" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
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
		$(".header .h_nav > li").eq(2).addClass("active")
	</script>


</body>

</html>