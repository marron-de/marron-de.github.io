<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">   

    <?php include "../script.php" ?>

</head>

<body class="logged">


    <div class="wrap main_wrap fullver">  


    	<?php include $path."common/header_login.php" ?>

    	<?php include $path."common/fixed_nav.php" ?>

    	<?php include $path."common/navbox.php" ?>


		<!-- container -->
		<div id="fullpage" class="container">
			
			<section class="section main_section ms1" id="section1">
				<div class="inner">
					<div class="swiper ms1_swiper">
						<div class="swiper-wrapper">
							<div class="swiper-slide item">
								<div class="leftbox">
									<p class="m_txt1" data-aos="fade-up" data-aos-delay="0">SAIL WITH ISABU</p>
									<p class="m_txt2" data-aos="fade-up" data-aos-delay="100">
										설렘을 싣고 <br>
										바다로 떠나다
									</p>
									<p class="m_txt3" data-aos="fade-up" data-aos-delay="200">
										이사부크루즈와 함께 시작하는 특별한 여행
									</p>
									<div class="m_morebox" data-aos="fade-up" data-aos-delay="300">
										<a href="<?php echo $path ?>reservation/list.php" class="m_more typeA">
											<span class="txt">크루즈 예약하기</span>
											<span class="arrow"></span>
										</a>
									</div>
								</div>
								<div class="rightbox" data-aos="fade-up">
									<div class="imgbox">
										<img src="<?php echo $path ?>img/ms1_img1.jpg" alt="" class="img">
									</div>
									<div class="bottom">
										<div class="titbox">
											<span class="num">01</span>
											<span class="tit">Your Journey Begins Here</span>
										</div>
										<div class="ms1_controls">
											<div class="swiper-button-prev prev_btn btn">
												<i data-lucide="arrow-left" class="icon"></i>
												<span class="txt">prev</span>
											</div>      
											<div class="bar"></div>
											<div class="swiper-button-next next_btn btn">
												<span class="txt">next</span>
												<i data-lucide="arrow-right" class="icon"></i>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="swiper-slide item">
								<div class="leftbox">
									<p class="m_txt1" data-aos="fade-up" data-aos-delay="0">ROMANTIC CRUISE</p>
									<p class="m_txt2" data-aos="fade-up" data-aos-delay="100">
										크루즈 위에서 <br>
										낭만을 만나다
									</p>
									<p class="m_txt3" data-aos="fade-up" data-aos-delay="200">
										아름다운 여수 밤바다를 즐기는 낭만적인 항해 
									</p>
									<div class="m_morebox" data-aos="fade-up" data-aos-delay="300">
										<a href="<?php echo $path ?>reservation/list.php" class="m_more typeA">
											<span class="txt">크루즈 예약하기</span>
											<span class="arrow"></span>
										</a>
									</div>
								</div>
								<div class="rightbox" data-aos="fade-up">
									<div class="imgbox">
										<img src="<?php echo $path ?>img/ms1_img2.jpg" alt="" class="logo">
									</div>
									<div class="bottom">
										<div class="titbox">
											<span class="num">02</span>
											<span class="tit">A Voyage of Romance</span>
										</div>
										<div class="ms1_controls">
											<div class="swiper-button-prev prev_btn btn">
												<i data-lucide="arrow-left" class="icon"></i>
												<span class="txt">prev</span>
											</div>      
											<div class="bar"></div>
											<div class="swiper-button-next next_btn btn">
												<span class="txt">next</span>
												<i data-lucide="arrow-right" class="icon"></i>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="swiper-slide item">
								<div class="leftbox">
									<p class="m_txt1" data-aos="fade-up" data-aos-delay="0">FIREWORKS CRUISE</p>
									<p class="m_txt2" data-aos="fade-up" data-aos-delay="100">
										밤바다 위로 <br>
										불꽃이 피어나다
									</p>
									<p class="m_txt3" data-aos="fade-up" data-aos-delay="200">
										크루즈에서 즐기는 눈부신 선상 불꽃쇼
									</p>
									<div class="m_morebox" data-aos="fade-up" data-aos-delay="300">
										<a href="<?php echo $path ?>reservation/list.php" class="m_more typeA">
											<span class="txt">크루즈 예약하기</span>
											<span class="arrow"></span>
										</a>
									</div>
								</div>
								<div class="rightbox" data-aos="fade-up">
									<div class="imgbox">
										<img src="<?php echo $path ?>img/ms1_img3.jpg" alt="" class="logo">
									</div>
									<div class="bottom">
										<div class="titbox">
											<span class="num">03</span>
											<span class="tit">Light Up the Night</span>
										</div>
										<div class="ms1_controls">
											<div class="swiper-button-prev prev_btn btn">
												<i data-lucide="arrow-left" class="icon"></i>
												<span class="txt">prev</span>
											</div>      
											<div class="bar"></div>
											<div class="swiper-button-next next_btn btn">
												<span class="txt">next</span>
												<i data-lucide="arrow-right" class="icon"></i>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>
			
			<section class="section main_section ms2" id="section2">
				<div class="inner">
					<div class="m_titwrap" data-aos="fade-up">
						<div class="m_titbox">
							<p class="m_txt1">NOTICE & INFORMATION</p>
							<p class="m_txt2">즐거운 항해를 위한 안내</p>
						</div>
						<div class="m_controls ms2_controls">
							<div class="swiper-pagination paging"></div>
							<div class="bntbox">
								<div class="swiper-button-prev prev_btn"></div>      
								<div class="swiper-button-next next_btn"></div>
							</div>
						</div>
					</div>
					<div class="contbox" data-aos="fade-up">
						<div class="swiper ms2_swiper">
							<div class="swiper-wrapper">
								<div class="swiper-slide item">
									<a href="" class="link">
										<i data-lucide="move-up-right" class="icon"></i>
										<p class="num">01</p>
										<div class="bottom">
											<p class="tit">단체버스 이용안내</p>
											<p class="desc">단체 이용 안내를 확인하세요</p>
										</div>
									</a>
								</div>
								<div class="swiper-slide item">
									<a href="" class="link">
										<i data-lucide="move-up-right" class="icon"></i>
										<p class="num">02</p>
										<div class="bottom">
											<p class="tit">우천 시에도 정상 운항</p>
											<p class="desc">기상에 따른 운항 안내를 확인하세요</p>
										</div>
									</a>
								</div>
								<div class="swiper-slide item">
									<a href="" class="link">
										<i data-lucide="move-up-right" class="icon"></i>
										<p class="num">03</p>
										<div class="bottom">
											<p class="tit">신분증 지참 안내</p>
											<p class="desc">승선 전 준비사항을 확인하세요</p>
										</div>
									</a>
								</div>
								<div class="swiper-slide item">
									<a href="" class="link">
										<i data-lucide="move-up-right" class="icon"></i>
										<p class="num">04</p>
										<div class="bottom">
											<p class="tit">단체버스 이용안내</p>
											<p class="desc">단체 이용 안내를 확인하세요</p>
										</div>
									</a>
								</div>
								<div class="swiper-slide item">
									<a href="" class="link">
										<i data-lucide="move-up-right" class="icon"></i>
										<p class="num">05</p>
										<div class="bottom">
											<p class="tit">우천 시에도 정상 운항</p>
											<p class="desc">기상에 따른 운항 안내를 확인하세요</p>
										</div>
									</a>
								</div>
								<div class="swiper-slide item">
									<a href="" class="link">
										<i data-lucide="move-up-right" class="icon"></i>
										<p class="num">06</p>
										<div class="bottom">
											<p class="tit">신분증 지참 안내</p>
											<p class="desc">승선 전 준비사항을 확인하세요</p>
										</div>
									</a>
								</div>
							</div>
						</div>
					</div>									
				</div>
			</section>
			
			<section class="section main_section ms3" id="section3">
				<div class="inner">
					<div class="m_titwrap" data-aos="fade-up">
						<div class="m_titbox">
							<p class="m_txt1">THE CRUISES</p>
							<p class="m_txt2">당신의 여행을 더욱 특별하게</p>
							<p class="m_txt3">
								이사부크루즈의 다채로운 크루즈 상품을 만나보세요
							</p>
						</div>
					</div>
					<div class="contbox">
						<div class="slidebox" data-aos="fade-up">
							<div class="swiper ms3_swiper">
								<div class="swiper-wrapper">
									<div class="swiper-slide item">
										<div class="imgbox">
											<img src="<?php echo $path ?>img/ms3_img1.jpg" alt="" class="img">
										</div>
										<div class="txtbox">
											<p class="tit">야경불꽃크루즈</p>
											<p class="desc">
												여수 밤바다를 수놓는 <br>
												화려한 불꽃과 함께하는 <br>
												특별한 선상 불꽃투어
											</p>
											<a href="<?php echo $path ?>cruise/cruise1.php" class="m_more typeA">
												<span class="txt">상품 상세보기  </span>
												<span class="arrow"></span>
											</a>
										</div>
									</div>
									<div class="swiper-slide item">
										<div class="imgbox">
											<img src="<?php echo $path ?>img/ms3_img2.jpg" alt="" class="img">
										</div>
										<div class="txtbox">
											<p class="tit">낭만밤바다크루즈</p>
											<p class="desc">
												아름다운 야경을 따라 <br>
												바다 위에서 즐기는 <br>
												낭만 가득한 야경투어
											</p>
											<a href="<?php echo $path ?>cruise/cruise2.php" class="m_more typeA">
												<span class="txt">상품 상세보기  </span>
												<span class="arrow"></span>
											</a>
										</div>
									</div>
									<div class="swiper-slide item">
										<div class="imgbox">
											<img src="<?php echo $path ?>img/ms3_img3.jpg" alt="" class="img">
										</div>
										<div class="txtbox">
											<p class="tit">해상관광크루즈</p>
											<p class="desc">
												푸른 바다를 가르며 <br>
												여수의 해안 절경을 만나는 <br>
												여유로운 주간 해상투어
											</p>
											<a href="<?php echo $path ?>cruise/cruise3.php" class="m_more typeA">
												<span class="txt">상품 상세보기  </span>
												<span class="arrow"></span>
											</a>
										</div>
									</div>
									<div class="swiper-slide item">
										<div class="imgbox">
											<img src="<?php echo $path ?>img/ms3_img4.jpg" alt="" class="img">
										</div>
										<div class="txtbox">
											<p class="tit">불꽃투어+예술랜드</p>
											<p class="desc">
												예술랜드부터 불꽃투어까지 <br>
												여수의 낮과 밤을 한 번에 <br>
												즐기는 특별한 패키지
											</p>
											<a href="<?php echo $path ?>cruise/cruise4.php" class="m_more typeA">
												<span class="txt">상품 상세보기  </span>
												<span class="arrow"></span>
											</a>
										</div>
									</div>									
								</div>
								<div class="m_controls ms3_controls">
									<div class="swiper-scrollbar scrollbar"></div>
									<div class="swiper-pagination paging"></div>
								</div>
							</div>   
						</div>
					</div>
				</div>
			</section>
			
			<section class="section main_section ms4" id="section4">
				<div class="inner">
					<div class="contbox">
						<div class="txtbox" data-aos="fade-up">
							<p class="m_txt1">ABOUT ISABU CRUISE</p>
							<p class="m_txt2">특별한 항해의 시작</p>
							<p class="m_txt3">
								여수의 바다를 누비는 이사부크루즈를 소개합니다
							</p>
							<p class="txt1">
								넓고 여유로운 선상 공간에서 <br>
								바다 위 특별한 순간을 경험해 보세요
							</p>
							<a href="<?php echo $path ?>company/about.php" class="m_more typeA">
								<span class="txt">선박 안내 더보기</span>
								<span class="arrow"></span>
							</a>
						</div>
						<div class="imgbox" data-aos="fade-up">
							<img src="<?php echo $path ?>img/ms4_img.jpg" alt="" class="img">
						</div>
					</div>
				</div>
			</section>

			<section class="section main_section ms5" id="section5">
				<div class="inner">
					<div class="m_titwrap" data-aos="fade-up">
						<div class="m_titbox">
							<p class="m_txt1">Marine Weather</p>
							<p class="m_txt2">오늘의 바다, 기상정보</p>
							<p class="m_txt3">
								탑승 전 해상 기상정보를 확인해 주세요
							</p>
						</div>
					</div>
					<div class="contbox" data-aos="fade-up">
						<div class="leftbox">
							<div class="top">
								<div class="iconbox">
									<img src="<?php echo $path ?>img/weather_icon3.png" alt="" class="icon">
								</div>
								<p class="tit">여수 해상 기상</p>
								<p class="temper">20°C</p>
							</div>
							<div class="bottom">
								<p class="state">맑음</p>
								<p class="location">전라남도 여수시</p>
								<p class="date">수요일, PM 09:00</p>
							</div>
						</div>
						<div class="rightbox">		
							<div class="top">
								<div class="item">
									<p class="tit">풍속</p>
									<p class="desc">
										<img src="<?php echo $path ?>img/ic_wind.png" alt="" class="icon">
										<span>약함</span>
									</p>
								</div>
								<div class="item">
									<p class="tit">강수확률</p>
									<p class="desc">30%</p>
								</div>
								<div class="item">
									<p class="tit">습도</p>
									<p class="desc">22%</p>
								</div>
								<div class="item">
									<p class="tit">일출</p>
									<p class="desc">06:42</p>
								</div>
								<div class="item">
									<p class="tit">일몰</p>
									<p class="desc">18:47</p>
								</div>
							</div>
							<div class="line"></div>	
							<div class="bottom">
								<div class="statebox state1">
									<!-- 상태 : 운행가능 -->
									<div class="state state1">
										<p class="title">
											오늘의 날씨는 <br class="tablet">
											열기구 운항에 적합합니다.
										</p>
										<img src="<?php echo $path ?>img/face_icon1.png" alt="" class="icon">
									</div>
									<!-- 상태 : 확인중 -->
									<div class="state state2"> 
										<p class="title">
											기상 확인 중입니다. <br class="tablet">
											운항 여부 안내 예정입니다.
										</p>
										<img src="<?php echo $path ?>img/face_icon2.png" alt="" class="icon">
									</div>
									<!-- 상태 : 운행불가능 -->
									<div class="state state3">
										<p class="title">
											현재 기상으로는 <br class="tablet">
											열기구 운항이 어렵습니다.
										</p>
										<img src="<?php echo $path ?>img/face_icon3.png" alt="" class="icon">
									</div>
								</div>				
								<div class="recommbox">
									<p class="title">크루즈 추천 시간대</p>
									<div class="box">
										<div class="item">
											<i class="icon ph ph-thumbs-up"></i>
											<p class="txt">
												<span class="tit">추천 시간대</span>
												<span class="desc">일출 후 1-2시간</span>
											</p>
										</div>
										<div class="item">
											<i class="icon ph ph-clock"></i>
											<p class="txt">
												<span class="tit">오늘 최적 시간</span>
												<span class="desc">06:10-07:40</span>
											</p>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>			
					
			<section class="section main_section ms6" id="section6">
				<div class="inner">
					<div class="contbox">
						<div class="leftbox" data-aos="fade-up">
							<p class="m_txt1">How to use</p>
							<p class="m_txt2">처음이라도 어렵지 않아요</p>
							<p class="m_txt3">
								예약부터 승선까지, 크루즈 이용 방법을 안내합니다
							</p>
						</div>
						<div class="rightbox" data-aos="fade-up">
							<div class="item">
								<div class="bar"></div>
								<div class="numbox">
									<p class="num">01</p>
								</div>
								<div class="txtbox">
									<p class="tit">온라인 예약</p>
									<p class="desc">
										회원가입 없이 예약 및 결제 가능 <br>
										예약 완료 후 문자로 예약정보 발송
									</p>
								</div>
							</div>
							<div class="item">
								<div class="bar"></div>
								<div class="numbox">
									<p class="num">02</p>
								</div>
								<div class="txtbox">
									<p class="tit">크루즈사 도착</p>
									<p class="desc">
										신분증 원본 필수 지참 <br>
										예약자명과 연락처로 예약 조회
									</p>
								</div>
							</div>
							<div class="item">
								<div class="bar"></div>
								<div class="numbox">
									<p class="num">03</p>
								</div>
								<div class="txtbox">
									<p class="tit">승선명부 작성</p>
									<p class="desc">
										신분증 원본 필수 지참 <br>
										승선자 전원 승선명부 작성
									</p>
								</div>
							</div>
							<div class="item">
								<div class="bar"></div>
								<div class="numbox">
									<p class="num">04</p>
								</div>
								<div class="txtbox">
									<p class="tit">매표소 승선권발권</p>
									<p class="desc">
										본인 및 예약 확인 후 승선권 발권 <br>
										승선자 전원 신분증 필수 지참
									</p>
								</div>
							</div>
							<div class="item">
								<div class="bar"></div>
								<div class="numbox">
									<p class="num">05</p>
								</div>
								<div class="txtbox">
									<p class="tit">크루즈 탑승</p>
									<p class="desc">
										승선권 발권 완료 후 <br>
										안내에 따라 순서대로 탑승
									</p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>
					
			<section class="section main_section ms7" id="section7">
				<div class="inner">
					<div class="contbox">
						<div class="m_titwrap" data-aos="fade-up">
							<div class="m_titbox">
								<p class="m_txt1">Gallery</p>
								<p class="m_txt2">바다 위에서 만난 순간</p>
								<p class="m_txt3">
									이사부크루즈와 함께한 특별한 순간을 만나보세요
								</p>
							</div>
							<div class="m_controls ms7_controls">
								<div class="swiper-pagination paging"></div>
								<div class="bntbox">
									<div class="swiper-button-prev prev_btn"></div>      
									<div class="swiper-button-next next_btn"></div>
								</div>
							</div>
						</div>
						<div class="contbox" data-aos="fade-up">
							<div class="swiper ms7_swiper">
								<div class="swiper-wrapper">
									<div class="swiper-slide item">
										<img src="<?php echo $path ?>img/ms7_img1.jpg" alt="" class="img">
									</div>
									<div class="swiper-slide item">
										<img src="<?php echo $path ?>img/ms7_img2.jpg" alt="" class="img">
									</div>
									<div class="swiper-slide item">
										<img src="<?php echo $path ?>img/ms7_img3.jpg" alt="" class="img">
									</div>
									<div class="swiper-slide item">
										<img src="<?php echo $path ?>img/ms7_img4.jpg" alt="" class="img">
									</div>
									<div class="swiper-slide item">
										<img src="<?php echo $path ?>img/ms7_img5.jpg" alt="" class="img">
									</div>
									<div class="swiper-slide item">
										<img src="<?php echo $path ?>img/ms7_img6.jpg" alt="" class="img">
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>
					
			<section class="section main_section ms8" id="section8">
				<div class="inner">
					<div class="m_titwrap" data-aos="fade-up">
						<div class="m_titbox">
							<p class="m_txt1">Boarding location</p>
							<p class="m_txt2">이사부크루즈 승선장소</p>
							<p class="m_txt3">탑승 전 승선장 위치를 확인해 주세요</p>
						</div>
					</div>
					<div class="contbox" data-aos="fade-up">
						<div class="leftbox">
							<iframe src="https://www.google.com/maps/embed?pb=!1m5!3m3!1m2!1s0x356dd92662ade315%3A0x848853334e1f26eb!2z7Jes7IiY7J207IKs67aA7YGs66Oo7KaI!5e0!3m2!1sko!2skr!4v1796836992287!5m2!1sko!2skr" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>	
						</div>
						<div class="rightbox">
							<i class="icon" data-lucide="map-pin"></i>
							<div class="txtbox">
								<p class="tit">여수 이사부크루즈</p>
								<p class="desc">
									전라남도 여수시 돌산읍 돌산로 <br>
									3617-18 (이사부크루즈) 
								</p>
							</div>
							<a href="<?php echo $path ?>location/location.php" class="m_more typeB">
								<span class="txt">오시는 길 보기</span>
								<span class="arrow"></span>
							</a>
						</div>	
					</div>
				</div>
			</section>
					
			<section class="section main_section ms9" id="section9">
				<div class="inner">
					<div class="m_titwrap" data-aos="fade-up">
						<div class="m_titbox">
							<p class="m_txt1">FAQ & CONTACT</p>
							<p class="m_txt2">궁금한 점이 있으신가요?</p>
							<p class="m_txt3">
								크루즈 이용에 필요한 궁금증을 해결해 드립니다
							</p>
						</div>
					</div>
					<div class="contbox" data-aos="fade-up">
						<div class="leftbox">
							<div class="tab_wrap faq_wrap">
								<div class="tab_navbox">
									<div class="tab_nav on">
										<span class="link">전체</span>
									</div>
									<div class="tab_nav">
										<span class="link">운항 안내</span>
									</div>
									<div class="tab_nav">
										<span class="link">이용 안내</span>
									</div>
									<div class="tab_nav">
										<span class="link">기타 안내</span>
									</div>
								</div>
								<div class="tab_contbox">
									<div class="tab_cont on">
										<ul class="faq accordion">
											<li class="show">
												<div class="acc_tit">
													<span class="cate typeA">운항 안내</span>
													<span class="tit">승선 시 신분증이 필요한가요?</span>
													<span class="plus"></span>
												</div>
												<ul class="acc_cont" style="display: block;">
													<li>
														<div class="acc_desc">
															궁금한 사항을 편하게 문의하실 수 있습니다. <br>
															궁금한 사항을 편하게 문의하실 수 있습니다
														</div>
													</li>
												</ul>
											</li>
											<li>
												<div class="acc_tit">
													<span class="cate typeB">이용 안내</span>
													<span class="tit">승선 시 신분증이 필요한가요?</span>
													<span class="plus"></span>
												</div>
												<ul class="acc_cont">
													<li>
														<div class="acc_desc">
															궁금한 사항을 편하게 문의하실 수 있습니다. <br>
															궁금한 사항을 편하게 문의하실 수 있습니다
														</div>
													</li>
												</ul>
											</li>
											<li>
												<div class="acc_tit">
													<span class="cate typeC">기타 안내</span>
													<span class="tit">승선 시 신분증이 필요한가요?</span>
													<span class="plus"></span>
												</div>
												<ul class="acc_cont">
													<li>
														<div class="acc_desc">
															궁금한 사항을 편하게 문의하실 수 있습니다. <br>
															궁금한 사항을 편하게 문의하실 수 있습니다
														</div>
													</li>
												</ul>
											</li>
										</ul>
									</div>
									<div class="tab_cont">
										<ul class="faq accordion">
											<li class="show">
												<div class="acc_tit">
													<span class="cate typeA">운항 안내</span>
													<span class="tit">승선 시 신분증이 필요한가요?</span>
													<span class="plus"></span>
												</div>
												<ul class="acc_cont" style="display: block;">
													<li>
														<div class="acc_desc">
															궁금한 사항을 편하게 문의하실 수 있습니다. <br>
															궁금한 사항을 편하게 문의하실 수 있습니다
														</div>
													</li>
												</ul>
											</li>	
											<li>
												<div class="acc_tit">
													<span class="cate typeA">운항 안내</span>
													<span class="tit">승선 시 신분증이 필요한가요?</span>
													<span class="plus"></span>
												</div>
												<ul class="acc_cont">
													<li>
														<div class="acc_desc">
															궁금한 사항을 편하게 문의하실 수 있습니다. <br>
															궁금한 사항을 편하게 문의하실 수 있습니다
														</div>
													</li>
												</ul>
											</li>
											<li>
												<div class="acc_tit">
													<span class="cate typeA">운항 안내</span>
													<span class="tit">승선 시 신분증이 필요한가요?</span>
													<span class="plus"></span>
												</div>
												<ul class="acc_cont">
													<li>
														<div class="acc_desc">
															궁금한 사항을 편하게 문의하실 수 있습니다. <br>
															궁금한 사항을 편하게 문의하실 수 있습니다
														</div>
													</li>
												</ul>
											</li>
										</ul>
									</div>
									<div class="tab_cont">
										<ul class="faq accordion">
											<li class="show">
												<div class="acc_tit">
													<span class="cate typeB">이용 안내</span>
													<span class="tit">승선 시 신분증이 필요한가요?</span>
													<span class="plus"></span>
												</div>
												<ul class="acc_cont" style="display: block;">
													<li>
														<div class="acc_desc">
															궁금한 사항을 편하게 문의하실 수 있습니다. <br>
															궁금한 사항을 편하게 문의하실 수 있습니다
														</div>
													</li>
												</ul>
											</li>	
											<li>
												<div class="acc_tit">
													<span class="cate typeB">이용 안내</span>
													<span class="tit">승선 시 신분증이 필요한가요?</span>
													<span class="plus"></span>
												</div>
												<ul class="acc_cont">
													<li>
														<div class="acc_desc">
															궁금한 사항을 편하게 문의하실 수 있습니다. <br>
															궁금한 사항을 편하게 문의하실 수 있습니다
														</div>
													</li>
												</ul>
											</li>
											<li>
												<div class="acc_tit">
													<span class="cate typeB">이용 안내</span>
													<span class="tit">승선 시 신분증이 필요한가요?</span>
													<span class="plus"></span>
												</div>
												<ul class="acc_cont">
													<li>
														<div class="acc_desc">
															궁금한 사항을 편하게 문의하실 수 있습니다. <br>
															궁금한 사항을 편하게 문의하실 수 있습니다
														</div>
													</li>
												</ul>
											</li>
										</ul>
									</div>
									<div class="tab_cont">
										<ul class="faq accordion">
											<li class="show">
												<div class="acc_tit">
													<span class="cate typeC">기타 안내</span>
													<span class="tit">승선 시 신분증이 필요한가요?</span>
													<span class="plus"></span>
												</div>
												<ul class="acc_cont" style="display: block;">
													<li>
														<div class="acc_desc">
															궁금한 사항을 편하게 문의하실 수 있습니다. <br>
															궁금한 사항을 편하게 문의하실 수 있습니다
														</div>
													</li>
												</ul>
											</li>	
											<li>
												<div class="acc_tit">
													<span class="cate typeC">기타 안내</span>
													<span class="tit">승선 시 신분증이 필요한가요?</span>
													<span class="plus"></span>
												</div>
												<ul class="acc_cont">
													<li>
														<div class="acc_desc">
															궁금한 사항을 편하게 문의하실 수 있습니다. <br>
															궁금한 사항을 편하게 문의하실 수 있습니다
														</div>
													</li>
												</ul>
											</li>
											<li>
												<div class="acc_tit">
													<span class="cate typeC">기타 안내</span>
													<span class="tit">승선 시 신분증이 필요한가요?</span>
													<span class="plus"></span>
												</div>
												<ul class="acc_cont">
													<li>
														<div class="acc_desc">
															궁금한 사항을 편하게 문의하실 수 있습니다. <br>
															궁금한 사항을 편하게 문의하실 수 있습니다
														</div>
													</li>
												</ul>
											</li>
										</ul>
									</div>
								</div>
							</div>
						</div>
						<div class="rightbox">
							<div class="top">
								<a href="<?php echo $path ?>location/location.php" class="link">
									<span class="txt">오시는길</span>
									<i class="icon" data-lucide="arrow-up-right"></i>
								</a>
								<a href="tel:+1833-5880" class="link">
									<span class="txt">고객센터</span>
									<i class="icon" data-lucide="arrow-up-right"></i>
								</a>
							</div>
							<div class="line"></div>
							<div class="bottom">
								<img src="<?php echo $path ?>img/ms9_deco.png" alt="" class="deco">
								<p class="tit">예약 및 이용 문의</p>
								<p class="desc">
									크루즈 예약 및 이용에 대해 안내해 드립니다
								</p>
								<a href="<?php echo $path ?>community/contact.php" class="m_more typeC">
									<span class="txt">문의하기</span>
									<span class="arrow"></span>
								</a>
							</div>
						</div>
					</div>
				</div>
			</section>
			
			<section class="section footer last fp-auto-height" id="section10">
				<div class="f_inner inner">
					<div class="f_top">
						<div class="f_logobox">
							<img src="<?php echo $path ?>img/logo_w.png" alt="" class="logo">
						</div>
						<ul class="f_contbox accordion mob_acc">
							<li class="f_contitem f_contitem1">
								<p class="f_tit acc_tit">
									<span class="tit">주식회사 여수크루즈</span>
									<span class="arrow"></span>
								</p>
								<ul class="acc_cont">
									<li class="f_cont">
										<div class="f_infobox">
											<p class="f_txt">
												<span class="tit">대표</span>
												<span class="desc">이철호</span>
											</p>
											<p class="f_txt">
												<span class="tit">주소</span>
												<span class="desc">전라남도 여수시 돌산읍 돌산로 3617-18</span>
											</p>
											<p class="f_txt full">
												<span class="tit">사업자등록번호</span>
												<span class="desc">708-81-03755</span>
											</p>
											<p class="f_txt full">
												<span class="tit">통신판매신고</span>
												<span class="desc">제2026-전남여수-0050호</span>
											</p>
										</div>
									</li>
								</ul>
							</li>
							<li class="f_contitem f_contitem2">
								<p class="f_tit acc_tit">
									<span class="tit">크루즈 승선위치</span>
									<span class="arrow"></span>
								</p>
								<ul class="acc_cont">
									<li class="f_cont">
										<div class="txtbox">
											<p class="f_desc">평일 오전 9:00 ~ 오후 6:00</p>
											<p class="f_desc">점심 오후 12:00 ~ 오후 1:00</p>
										</div>
										<div class="btnbox">
											<a href="tel:+1588-0890" class="btn f_desc">현장전화</a>
											<a href="tel:+061-644-2000" class="btn f_desc">단체문의 </a>
										</div>
									</li>
								</ul>
							</li>
							<li class="f_contitem f_contitem3 f_contactbox">
								<p class="f_tit">상담 및 문의</p>
								<div class="f_contact">
									<a class="number" href="tel:+1833-5880">1833-5880</a>
									<div class="txtbox">
										<p class="f_desc">평일 오전 9:00 ~ 오후 6:00</p>
										<p class="f_desc">점심 오후 12:00 ~ 오후 1:00</p>
									</div>
								</div>
							</li>
						</ul>
					</div>	
					<div class="f_bottom">
						<div class="leftbox">
							<div class="f_navbox">
								<div class="btn" onclick="privacy_popup()">개인정보처리방침</div>
								<div class="btn" onclick="terms_popup()">서비스이용약관</div>
								<div class="btn" onclick="refund_popup()">취소 및 환불 정책</div>
							</div>
							<p class="copyright">
								©주식회사 여수크루즈. ALL RIGHTS RESERVED.
							</p>
						</div>
						<div class="rightbox">
							<div class="sns_box">
								<a href="" class="link" target="_balnk">
									<img src="<?php echo $path ?>img/ico_youtube.png" alt="" class="img">
								</a>
								<a href="" class="link" target="_balnk">
									<img src="<?php echo $path ?>img/ico_instagram.png" alt="" class="img">
								</a>
								<a href="" class="link" target="_balnk">
									<img src="<?php echo $path ?>img/ico_blog.png" alt="" class="img">
								</a>
								<a href="" class="link" target="_balnk">
									<img src="<?php echo $path ?>img/ico_facebook.png" alt="" class="img">
								</a>
								<a href="" class="link" target="_balnk">
									<img src="<?php echo $path ?>img/ico_kakao.png" alt="" class="img">
								</a>
							</div>
						</div>
					</div>
				</div>
			</section>
        </div>


    	<?php include $path."common/mob_nav.php" ?> <!-- 모바일 노출 -->

    	<?php //include $path."common/footer.php" ?>

    	<?php include $path."main/main_popup.php" ?>

		<?php include $path."common/terms_popup.php"; ?>

		<?php include $path."common/privacy_popup.php" ?>

		<?php include $path."common/refund_popup.php" ?>

		
    </div>


    <!-- JS -->
    <script src="<?php echo $path ?>js/common.js"></script>

	
	<!-- fullpage.js -->
    <link rel="stylesheet" href="<?php echo $path ?>css/fullpage.css">
    <script src="<?php echo $path ?>js/fullpage.js"></script>
    <script src="<?php echo $path ?>js/main.js"></script>


</body>

</html>