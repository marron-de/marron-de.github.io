<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php include "../script.php" ?>

</head>

<body>


    <div class="wrap reservation_wrap ver3">     


    	<?php include $path."common/header.php" ?>

    	<?php include $path."common/fixed_nav.php" ?>

    	<?php include $path."common/navbox.php" ?>


		<!-- container -->
		<div class="container">

			<div class="sub_topbanner">
				<div class="banner">
					<p class="sub">Book Now</p>
					<p class="tit">예약하기</p>
				</div>
				<div class="breadcrumb_box inner2">
					<div class="breadcrumb">
						<a href="<?php echo $path ?>index.php" class="home"></a>
						<span class="bar"></span>
						<div class="catebox">
							<button type="button" class="catetit cate_btn">
								<span class="txt">예약하기</span>
								<span class="arrow"></span>
							</button>
							<div class="popup cate_popup">
								<div class="linkbox">
									<a href="<?php echo $path ?>company/about.php" class="link">이사부소개</a>
									<a href="<?php echo $path ?>cruise/cruise1.php" class="link">상품안내</a>
									<a href="<?php echo $path ?>location/location.php" class="link">승선장소</a>
									<a href="<?php echo $path ?>guide/information.php" class="link">이용안내</a>
									<a href="<?php echo $path ?>community/notice.php" class="link">커뮤니티</a>
									<a href="<?php echo $path ?>reservation/list.php" class="link on">예약하기</a>
									<a href="<?php echo $path ?>mypage/bookings.php" class="link">마이페이지</a>
								</div>
							</div>
						</div>
						<span class="bar"></span>
						<div class="catebox">
							<button type="button" class="catetit cate_btn">
								<span class="txt">상품예약</span>
								<span class="arrow"></span>
							</button>
							<div class="popup cate_popup">
								<div class="linkbox">
									<a href="<?php echo $path ?>reservation/list.php" class="link on">상품예약</a>
									<a href="<?php echo $path ?>reservation/group.php" class="link">단쳬예약</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<section class="sub_section re_sec complete">
				<div class="inner">
					<div class="sub_titbox ver2">
						<p class="s_tit flexible">
							<span class="txt">결제완료</span>
							<img src="<?php echo $path ?>img/ic_complete.png" alt="" class="icon">
						</p>
						<p class="s_desc">
							결제가 완료되었습니다. <br>
							예약내역은 예약조회에서 확인하실 수 있습니다.
						</p>
					</div>
					<div class="infobox">
						<p class="title">야경불꽃크루즈</p>
						<div class="descbox">
							<div class="descitem">
								<p class="tit">예약 번호</p>
								<p class="desc">
									D17487797537B8F244
								</p>
							</div>
							<div class="descitem">
								<p class="tit">탑승권</p>
								<p class="desc">야경불꽃크루즈 탑승권</p>
							</div>
							<div class="descitem">
								<p class="tit">탑승 인원</p>
								<p class="desc">대인 2명 / 소인 1명</p>
							</div>
							<div class="descitem">
								<p class="tit">출항일정</p>
								<p class="desc">2026.01.16 (금) 17:30</p>
							</div>
							<div class="descitem total">
								<p class="tit">결제 금액</p>
								<p class="desc">94,000원</p>
							</div>
						</div>
					</div>
					<div class="button_box center">
						<a href="<?php echo $path ?>mypage/bookings.php" class="button typeB">예약조회</a>
						<a href="<?php echo $path ?>index.php" class="button typeA">메인으로</a>
					</div>
				</div>
			</section>
			
        </div>


    	<?php include $path."common/mob_nav.php" ?> <!-- 모바일 노출 -->

    	<?php include $path."common/footer.php" ?>
		
    </div>


    <!-- JS -->
    <script src="<?php echo $path ?>js/common.js"></script>


</body>

</html>