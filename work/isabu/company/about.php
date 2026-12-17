<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php include "../script.php" ?>

</head>

<body>


    <div class="wrap company_wrap">     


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
								<span class="txt">이사부소개</span>
								<span class="arrow"></span>
							</button>
							<div class="popup cate_popup">
								<div class="linkbox">
									<a href="<?php echo $path ?>company/about.php" class="link on">이사부소개</a>
									<a href="<?php echo $path ?>company/certification.php" class="link">인증현황</a>
									<a href="<?php echo $path ?>company/event.php" class="link">새해 해돋이</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			
			<section class="sub_section com_sec com_sec1">
				<div class="inner2">
					<div class="contbox">
						<div class="leftbox">
							<div class="sub_titbox">
								<p class="s_txt1">ABOUT ISABU CRUISE</p>
								<p class="s_txt2">특별한 항해의 시작, 이사부크루즈</p>
							</div>
							<div class="descbox">
								<p class="point">
									이사부크루즈호는 2010년부터 <br>
									여수의 바다를 누비는 대형 관광 유람선입니다
								</p>
								<p class="desc">
									이사부크루즈호는 800명(야간 700명)이 
									<br class="tablet">
									동시에 승선할 수 있는
									<br class="pc">
									총길이 61m, 폭 11m, <br class="tablet">
									무게 754톤의 대형 유람선입니다
									<br>
									<br>
									2009년 4월에 기공식을 시작으로 <br>
									2010년 5월, 진수 및 시운전을 하기까지 <br>
									약 14개월간의 건조기간을 거쳐 세상에 나왔습니다
									<br><br>
									<span class="bold">
										안전하고 편안한 크루즈 여행을 위해 
										<br class="tablet">
										최선을 다하고 있습니다
									</span>
								</p>
							</div>
						</div>
						<div class="rightbox">
							<p class="decotxt">Let’s Sail Away!</p>
							<div class="imgbox">
								<img src="<?php echo $path ?>img/com_img1.jpg" alt="">
							</div>
						</div>
					</div>
				</div>
			</section>
			
			<section class="sub_section com_sec com_sec2">
				<div class="inner2">
					<div class="sub_titbox">
						<p class="s_txt1">SHIP SPECIFICATIONS</p>
						<p class="s_txt2">선박 주요 제원</p>
					</div>
					<div class="swiper com_swiper1">
						<div class="swiper-wrapper">
							<div class="swiper-slide item">
								<img src="<?php echo $path ?>img/com_sec2_icon1.png" alt="" class="icon">
								<p class="number">01</p>
								<div class="bottom">
									<p class="tit">선명</p>
									<p class="sub">이사부크루즈</p>
								</div>
							</div>
							<div class="swiper-slide item">
								<img src="<?php echo $path ?>img/com_sec2_icon2.png" alt="" class="icon">
								<p class="number">02</p>
								<div class="bottom">
									<p class="tit">선종</p>
									<p class="sub">대형 관광 유람선</p>
								</div>
							</div>
							<div class="swiper-slide item">
								<img src="<?php echo $path ?>img/com_sec2_icon3.png" alt="" class="icon">
								<p class="number">03</p>
								<div class="bottom">
									<p class="tit">총톤수</p>
									<p class="sub">839톤</p>
								</div>
							</div>
							<div class="swiper-slide item">
								<img src="<?php echo $path ?>img/com_sec2_icon4.png" alt="" class="icon">
								<p class="number">04</p>
								<div class="bottom">
									<p class="tit">승선인원</p>
									<p class="sub">850명</p>
								</div>
							</div>
						</div>
					</div>
					
				</div>
			</section>
			
			<section class="sub_section com_sec com_sec3">
				<div class="inner2">
					<div class="sub_titbox">
						<p class="s_txt1">ONBOARD FACILITIES</p>
						<p class="s_txt2">선박 둘러보기</p>
					</div>
					<div class="swiper com_swiper2">
						<div class="swiper-wrapper">
							<div class="swiper-slide item">
								<div class="imgbox">
									<img src="<?php echo $path ?>img/com_sec3_img1.jpg" alt="" class="img">
								</div>
								<div class="txtbox">
									<div class="top">
										<span class="floor">1F</span>
										<span class="tit">클럽 데크</span>
									</div>
									<p class="desc">
										최고급 음향시설과 화려한 조명을  <br>
										갖춘 메인 공연장입니다 <br>
										조용한 크루즈 관람을 원하시는 고객님은 <br>
										3층 스카이 데크를 이용해 주세요 
									</p>
								</div>
							</div>
							<div class="swiper-slide item">
								<div class="imgbox">
									<img src="<?php echo $path ?>img/com_sec3_img2.jpg" alt="" class="img">
								</div>
								<div class="txtbox">
									<div class="top">
										<span class="floor">2F</span>
										<span class="tit">다이닝 데크</span>
									</div>
									<p class="desc">
										편안한 분위기에서 식사와 주류를 <br>
										즐길 수 있는 선상 레스토랑입니다 <br>
										돈가스, 치킨, 스낵류 등 <br>
										다양한 메뉴를 즐겨보세요
									</p>
								</div>
							</div>
							<div class="swiper-slide item">
								<div class="imgbox">
									<img src="<?php echo $path ?>img/com_sec3_img3.jpg" alt="" class="img">
								</div>
								<div class="txtbox">
									<div class="top">
										<span class="floor">3F</span>
										<span class="tit">스카이 데크</span>
									</div>
									<p class="desc">
										시원한 바닷바람과 탁 트인 전망을 <br>
										즐길 수 있는 야외 공간입니다 <br>
										아름다운 해상 풍경부터 화려한 불꽃쇼까지 <br>
										바다 위에서 감상해 보세요
									</p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>
			
			<section class="sub_section com_sec com_sec4">
				<div class="inner2">
					<div class="sub_titbox">
						<p class="s_txt1">SAFETY ON BOARD</p>
						<p class="s_txt2">안전한 항해를 위한 약속</p>
					</div>
					<div class="contbox">
						<div class="leftbox">
							<img src="<?php echo $path ?>img/com_sec4_img.jpg" alt="" class="img">
						</div>
						<div class="rightbox">
							<div class="item">
								<p class="tit">
									<span class="num">01</span> 전문 선원과 승무원
								</p>
								<p class="desc">
									전문 선원과 승무원의 필수 안전교육을 통해 <br>
									안전하고 편안한 항해를 준비합니다
								</p>
							</div>
							<div class="line"></div>
							<div class="item">
								<p class="tit">
									<span class="num">02</span> 정기적인 선박 점검
								</p>
								<p class="desc">
									매년 정기적인 선박 점검을 실시하여 <br>
									안전한 운항을 위해 노력합니다
								</p>
							</div>
							<div class="line"></div>
							<div class="item">
								<p class="tit">
									<span class="num">03</span> 체계적인 안전관리
								</p>
								<p class="desc">
									응급의료장비 구비 및 여객책임보험 가입으로 <br>
									만일의 사고에 대비하고 있습니다
								</p>
							</div>
						</div>
					</div>
				</div>
			</section>
			
			<section class="sub_section com_sec com_sec5">
				<div class="inner2">
					<div class="contbox">
						<div class="leftbox">
							<div class="sub_titbox">
								<p class="s_txt1">OUR STORY</p>
								<p class="s_txt2">이사부라는 이름에 담긴 의미</p>
							</div>
						</div>
						<div class="rightbox">
							<p class="tit">
								신라의 해상 개척 정신을 이어받은 이름, 이사부
							</p>
							<p class="desc">
								신라 장군 이사부의 해양 개척 정신을 기리며 <br>
								여수의 바다를 누비는 크루즈에 그 이름을 담았습니다 
								<br><br>
								바다 위에서 새로운 즐거움과 특별한 추억을 만나보세요
							</p>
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