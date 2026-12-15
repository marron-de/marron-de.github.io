<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php include "../script.php" ?>

</head>

<body>


    <div class="wrap reservation_wrap view">     


    	<?php include $path."common/header.php" ?>

    	<?php include $path."common/fixed_nav.php" ?>

    	<?php include $path."common/navbox.php" ?>


		<!-- container -->
		<div class="container">
			
			<section class="sub_section pr_sec view">
				<div class="inner view_gallery pc">
					<div class="gallbox box1">
						<div class="gallitem">
							<img src="<?php echo $path?>img/prd_view_pic1.jpg" alt="" class="img">
							<button type="button" class="gallview_btn" onclick="gallery_popup()">
								<img src="<?php echo $path ?>img/ic_pic_w.png" alt="" class="icon">
								<span class="txt">전체보기</span>
								<span class="count">1/24</span>
							</button>
						</div>
					</div>
					<div class="gallbox box2">
						<div class="gallitem">
							<img src="<?php echo $path ?>img/prd_view_pic2.jpg" alt="" class="img">
						</div>
						<div class="gallitem">
							<img src="<?php echo $path ?>img/prd_view_pic3.jpg" alt="" class="img">
						</div>
						<div class="gallitem">
							<img src="<?php echo $path ?>img/prd_view_pic4.jpg" alt="" class="img">
						</div>
						<div class="gallitem">
							<img src="<?php echo $path ?>img/prd_view_pic5.jpg" alt="" class="img">
						</div>
					</div>
				</div>
				<div class="inner view_gallery swiper tablet">
					<div class="swiper-wrapper">
						<div class="swiper-slide gallbox box1">
							<div class="gallitem">
								<img src="<?php echo $path?>img/prd_view_pic1.jpg" alt="" class="img">
							</div>
						</div>
						<div class="swiper-slide gallbox box1">
							<div class="gallitem">
								<img src="<?php echo $path?>img/prd_view_pic2.jpg" alt="" class="img">
							</div>
						</div>
						<div class="swiper-slide gallbox box1">
							<div class="gallitem">
								<img src="<?php echo $path?>img/prd_view_pic3.jpg" alt="" class="img">
							</div>
						</div>
						<div class="swiper-slide gallbox box1">
							<div class="gallitem">
								<img src="<?php echo $path?>img/prd_view_pic4.jpg" alt="" class="img">
							</div>
						</div>
						<div class="swiper-slide gallbox box1">
							<div class="gallitem">
								<img src="<?php echo $path?>img/prd_view_pic5.jpg" alt="" class="img">
							</div>
						</div>
					</div>
					<button type="button" class="gallview_btn" onclick="gallery_popup()">
						<img src="<?php echo $path ?>img/ic_pic_w.png" alt="" class="icon">
						<span class="txt">전체보기</span>
						<span class="count">1/24</span>
					</button>
					<div class="controls">
						<div class="swiper-button-prev prev_btn"></div>      
						<div class="swiper-button-next next_btn"></div>
					</div>
				</div>	

				<div class="inner2 layout">
					<div class="cont_area">
						<div class="view_top">		
							<div class="titbox">
								<p class="tit">야경불꽃크루즈</p>
								<p class="desc">
									여수 밤바다의 아름다운 야경과 화려한 선상 불꽃쇼를 함께 즐겨보세요
								</p>
								<div class="badgebox">
									<span class="badge typeB">NEW</span>
									<span class="badge typeC">HOT</span>
									<span class="badge typeD">BEST</span>
									<span class="badge typeE">TICKET</span>
								</div>
								<div class="detailbox">
									<div class="de_item">
										<img src="<?php echo $path ?>img/prd_rate.png" alt="" class="icon">
										<span class="txt">
											<span class="bold">4.3</span>/5
										</span>
									</div>
									<div class="de_item">
										<img src="<?php echo $path ?>img/prd_talk.png" alt="" class="icon">
										<span class="txt">
											<span class="bold">13,463</span>개의 후기
										</span>
									</div>
									<div class="sns_box">
										<button type="button" class="sns_btn share_btn"></button>
										<a href="#Map" type="button" class="sns_btn map_btn"></a>
									</div>
								</div>
							</div>
							<div class="infobox">
								<div class="infoitem">
									<p class="tit">상품종류</p>
									<p class="desc">불꽃투어</p>
								</div>
								<div class="infoitem">
									<p class="tit">주의사항</p>
									<p class="desc">신분증 원본 필수 지참</p>
								</div>
								<div class="infoitem">
									<p class="tit">승선장소</p>
									<p class="desc">전라남도 여수시 돌산읍 돌산로 3617-18</p>
								</div>
								<div class="infoitem">
									<p class="tit">이용일</p>
									<p class="desc">예약한 날짜 및 회차에 이용 가능</p>
								</div>
								<div class="infoitem">
									<p class="tit">소요시간</p>
									<p class="desc">약 70분</p>
								</div>
								<div class="infoitem">
									<p class="tit">판매가</p>
									<p class="desc">18,000원부터</p>
								</div>
							</div>
							<div class="keybox">
								<p class="tit">
									<span class="txt">KEY POINTS</span>
									<img src="<?php echo $path ?>img/ic_twinkle.png" alt="" class="icon">
								</p>
								<p class="desc">
									예약 완료 후 문자로 예약정보가 발송됩니다 <br>
									출항 30분 전까지 신분증 원본을 지참하여 매표소에 도착해 주세요 <br>
									기상 및 현장 상황에 따라 운항 일정이 변경될 수 있습니다
								</p>
							</div>
						</div>
						<div class="view_content">
							<div class="tab_navbox">
								<div class="tab_nav on">
									<a href="#Options" class="link">예약</a>
								</div>
								<div class="tab_nav">
									<a href="#Detail" class="link">소개</a>
								</div>
								<div class="tab_nav">
									<a href="#Policy" class="link">취소/환불</a>
								</div>
								<div class="tab_nav">
									<a href="#Map" class="link">승선장소</a>
								</div>
								<div class="tab_nav">
									<a href="#Review" class="link">리뷰</a>
								</div>
							</div>
							<div class="view_contbox">								
								<section id="Options" class="vc_sec vc_sec_option">
									<div class="vc_box vc_box1">
										<div class="weather_box">
											<div class="datebox">
												<p class="desc">2026.12</p>
												<p class="tit">04일(금)</p>
											</div>
											<div class="swiper week_swiper weekbox">
												<div class="swiper-wrapper">
													<div class="swiper-slide item">
														<p class="day">Mon</p>
														<div class="icon">
															<img src="<?php echo $path ?>img/weather_icon1.png" alt="" class="img">
														</div>
														<p class="rain">30%</p>
														<p class="wind">
															<span class="icon" style="transform: rotate(-45deg);"></span>
															<span class="txt">강</span>
														</p>
													</div>
													<div class="swiper-slide item">
														<p class="day">Tue</p>
														<div class="icon">
															<img src="<?php echo $path ?>img/weather_icon5.png" alt="" class="img">
														</div>
														<p class="rain">30%</p>
														<p class="wind">
															<span class="icon" style="transform: rotate(-90deg);"></span>
															<span class="txt">약</span>
														</p>
													</div>
													<div class="swiper-slide item">
														<p class="day">Wed</p>
														<div class="icon">
															<img src="<?php echo $path ?>img/weather_icon3.png" alt="" class="img">
														</div>
														<p class="rain">20%</p>
														<p class="wind">
															<span class="icon" style="transform: rotate(-90deg);"></span>
															<span class="txt">약</span>
														</p>
													</div>
													<div class="swiper-slide item">
														<p class="day">Thu</p>
														<div class="icon">
															<img src="<?php echo $path ?>img/weather_icon6.png" alt="" class="img">
														</div>
														<p class="rain">50%</p>
														<p class="wind">
															<span class="icon" style="transform: rotate(-90deg);"></span>
															<span class="txt">약간 강</span>
														</p>
													</div>
													<div class="swiper-slide item on">
														<p class="day">Fri</p>
														<div class="icon">
															<img src="<?php echo $path ?>img/weather_icon8.png" alt="" class="img">
														</div>
														<p class="rain">70%</p>
														<p class="wind">
															<span class="icon" style="transform: rotate(-45deg);"></span>
															<span class="txt">약간 강</span>
														</p>
													</div>
													<div class="swiper-slide item">
														<p class="day blue">Sat</p>
														<div class="icon">
															<img src="<?php echo $path ?>img/weather_icon9.png" alt="" class="img">
														</div>
														<p class="rain">20%</p>
														<p class="wind">
															<span class="icon" style="transform: rotate(-90deg);"></span>
															<span class="txt">강</span>
														</p>
													</div>
													<div class="swiper-slide item">
														<p class="day red">Sun</p>
														<div class="icon">
															<img src="<?php echo $path ?>img/weather_icon10.png" alt="" class="img">
														</div>
														<p class="rain">30%</p>
														<p class="wind">
															<span class="icon" style="transform: rotate(-45deg);"></span>
															<span class="txt">약</span>
														</p>
													</div>
												</div>
											</div>
										</div>
										<div class="calender_wrap">
											<div class="calender ver3">
												<div class="cal_head">
													<button type="button" class="cal_btn prev"></button>
													<div class="cal_date">
														<select class="date_select">
															<option value="2020">2020년</option>
															<option value="2021">2021년</option>
															<option value="2022">2022년</option>
															<option value="2023">2023년</option>
															<option value="2024">2024년</option>
															<option value="2025">2025년</option>
															<option value="2026" selected>2026년</option>
															<option value="2027">2027년</option>
															<option value="2028">2028년</option>
															<option value="2029">2029년</option>
															<option value="2030">2030년</option>
														</select>
														<select class="date_select">
															<option value="1">01월</option>
															<option value="2">02월</option>
															<option value="3">03월</option>
															<option value="4">04월</option>
															<option value="5">05월</option>
															<option value="6">06월</option>
															<option value="7">07월</option>
															<option value="8">08월</option>
															<option value="9">09월</option>
															<option value="10">10월</option>
															<option value="11">11월</option>
															<option value="12" selected>12월</option>
														</select>
													</div>
													<button type="button" class="cal_btn next"></button>
												</div>
												<div class="cal_body">
													<div class="week_day">
														<div class="day red">S</div>
														<div class="day">M</div>
														<div class="day">T</div>
														<div class="day">W</div>
														<div class="day">T</div>
														<div class="day">F</div>
														<div class="day blue">S</div>
													</div>
													<div class="week_date">
														<div class="date red hide">
															<span class="num">29</span>
															<span class="price">20석</span>
														</div>
														<div class="date hide">
															<span class="num">30</span>
															<span class="price">20석</span>
														</div>
														<div class="date hide">
															<span class="num">1</span>
															<span class="price">20석</span>
														</div>
														<div class="date hide">
															<span class="num">2</span>
															<span class="price">20석</span>
														</div>
														<div class="date today soldout">
															<span class="num">3</span>
															<span class="price">매진</span>
														</div>
														<div class="date selectable">
															<span class="num">4</span>
															<span class="price">20석</span>
														</div>
														<div class="date blue selectable">
															<span class="num">5</span>
															<span class="price">20석</span>
														</div>
													</div>
													<div class="week_date">
														<div class="date red selectable">
															<span class="num">6</span>
															<span class="price">20석</span>
														</div>
														<div class="date soldout">
															<span class="num">7</span>
															<span class="price">매진</span>
														</div>
														<div class="date soldout">
															<span class="num">8</span>
															<span class="price">매진</span>
														</div>
														<div class="date soldout">
															<span class="num">9</span>
															<span class="price">매진</span>
														</div>
														<div class="date soldout">
															<span class="num">10</span>
															<span class="price">매진</span>
														</div>
														<div class="date selectable selected">
															<span class="num">11</span>
															<span class="price">20석</span>
														</div>
														<div class="date blue selectable">
															<span class="num">12</span>
															<span class="price">20석</span>
														</div>
													</div>
													<div class="week_date">
														<div class="date red selectable">
															<span class="num">13</span>
															<span class="price">20석</span>
														</div>
														<div class="date soldout">
															<span class="num">14</span>
															<span class="price">매진</span>
														</div>
														<div class="date soldout">
															<span class="num">15</span>
															<span class="price">매진</span>
														</div>
														<div class="date soldout">
															<span class="num">16</span>
															<span class="price">매진</span>
														</div>
														<div class="date soldout">
															<span class="num">17</span>
															<span class="price">매진</span>
														</div>
														<div class="date selectable">
															<span class="num">18</span>
															<span class="price">20석</span>
														</div>
														<div class="date blue selectable">
															<span class="num">19</span>
															<span class="price">20석</span>
														</div>
													</div>
													<div class="week_date">
														<div class="date red selectable">
															<span class="num">20</span>
															<span class="price">20석</span>
														</div>
														<div class="date soldout">
															<span class="num">21</span>
															<span class="price">매진</span>
														</div>
														<div class="date soldout">
															<span class="num">22</span>
															<span class="price">매진</span>
														</div>
														<div class="date soldout">
															<span class="num">23</span>
															<span class="price">매진</span>
														</div>
														<div class="date selectable">
															<span class="num">24</span>
															<span class="price">20석</span>
														</div>
														<div class="date selectable">
															<span class="num">25</span>
															<span class="price">20석</span>
														</div>
														<div class="date blue selectable">
															<span class="num">26</span>
															<span class="price">20석</span>
														</div>
													</div>
													<div class="week_date">
														<div class="date red selectable">
															<span class="num">27</span>
															<span class="price">20석</span>
														</div>
														<div class="date soldout">
															<span class="num">28</span>
															<span class="price">매진</span>
														</div>
														<div class="date soldout">
															<span class="num">29</span>
															<span class="price">매진</span>
														</div>
														<div class="date soldout">
															<span class="num">30</span>
															<span class="price">매진</span>
														</div>
														<div class="date selectable">
															<span class="num">31</span>
															<span class="price">20석</span>
														</div>
														<div class="date hide">
															<span class="num">1</span>
															<span class="price">20석</span>
														</div>
														<div class="date blue hide">
															<span class="num">2</span>
															<span class="price">20석</span>
														</div>
													</div>
												</div>
												<div class="cal_labels">
													<div class="check_box">
														<input type="checkbox" name="2weeks" id="2weeks" class="input_check">
														<label for="2weeks" class="label_check">2주단위</label>
													</div>
													<div class="item">
														<span class="dot dot1"></span>
														<span class="txt">오늘</span>
													</div>
													<div class="item">
														<span class="dot dot2"></span>
														<span class="txt">예약가능</span>
													</div>
													<div class="item">
														<span class="dot dot3"></span>
														<span class="txt">선택완료</span>
													</div>
													<div class="item">
														<span class="dot dot4"></span>
														<span class="txt">마감/휴일</span>
													</div>
													<div class="item">
														<span class="dot dot5"></span>
														<span class="txt">매진</span>
													</div>
												</div>
											</div>
										</div>
										<div class="radio_wrap">
											<div class="radio_box">
												<input type="radio" name="prd_opt" id="prd_opt1" class="input_radio prd_opt">
												<label for="prd_opt1" class="label_radio">
													<span class="time">12:00</span>
													<span class="num"><span class="color">잔여 99매</span> / 100매</span>
												</label>
											</div>
											<div class="radio_box">
												<input type="radio" name="prd_opt" id="prd_opt2" class="input_radio prd_opt" checked>
												<label for="prd_opt2" class="label_radio">
													<span class="time">14:00</span>
													<span class="num"><span class="color">잔여 99매</span> / 100매</span>
												</label>
											</div>
											<div class="radio_box">
												<input type="radio" name="prd_opt" id="prd_opt3" class="input_radio prd_opt">
												<label for="prd_opt3" class="label_radio">
													<span class="time">16:00</span>
													<span class="num"><span class="color">잔여 99매</span> / 100매</span>
												</label>
											</div>
											<div class="radio_box">
												<input type="radio" name="prd_opt" id="prd_opt4" class="input_radio prd_opt">
												<label for="prd_opt4" class="label_radio">
													<span class="time">18:00</span>
													<span class="num"><span class="color">잔여 99매</span> / 100매</span>
												</label>
											</div>
											<div class="radio_box">
												<input type="radio" name="prd_opt" id="prd_opt5" class="input_radio prd_opt">
												<label for="prd_opt5" class="label_radio">
													<span class="time">20:00</span>
													<span class="num"><span class="color">잔여 99매</span> / 100매</span>
												</label>
											</div>
										</div>
									</div>
								</section>
																
								<section id="Detail" class="vc_sec vc_sec_detail">
									<div class="vc_box vc_box1">
										<div class="vc_titbox">
											<p class="vc_title">소개</p>
										</div>
										<div class="vc_contbox">
											<div class="imgbox">
												<img src="<?php echo $path ?>img/deatil_img1.jpg" alt="">				
											</div>			
											<div class="view_morebox">
												<button type="button" class="view_more">
													<span class="txt">더보기</span>
													<span class="arrow"></span>
												</button>
											</div>	
										</div>	
									</div>

									<div class="vc_box vc_box2">
										<div class="vc_titbox">
											<p class="vc_title">일정안내</p>
										</div>
										<div class="vc_contbox">
											<div class="item">
												<div class="stepbox">
													<div class="dot"></div>
													<div class="line"></div>
												</div>
												<div class="contbox">
													<p class="title">일정 타이틀</p>
													<div class="info">
														<p class="infotxt">
															<img src="<?php echo $path ?>img/ic_min_map.png" alt="" class="icon">
															<a href="" class="txt" target="_blank">장소 타이틀</a>
														</p>
													</div>
													<div class="descbox">
														<p class="desc">
															일정에 대한 설명입니다. 일정에 대한 설명입니다.
														</p>
													</div>
												</div>
												<div class="imgbox">
													<img src="<?php echo $path ?>img/prd_view_pic1.jpg" alt="" class="img">
												</div>
											</div>
											<div class="item">
												<div class="stepbox">
													<div class="dot"></div>
													<div class="line"></div>
												</div>
												<div class="contbox">
													<p class="title">일정 타이틀</p>
													<div class="info">
														<p class="infotxt">
															<img src="<?php echo $path ?>img/ic_min_time.png" alt="" class="icon">
															<span class="txt">40분 소요</span>
														</p>
													</div>
													<div class="descbox">
														<p class="desc">
															일정에 대한 설명입니다. 일정에 대한 설명입니다.
														</p>
													</div>
												</div>
												<div class="imgbox">
													<img src="<?php echo $path ?>img/prd_view_pic2.jpg" alt="" class="img">
												</div>
											</div>
											<div class="item">
												<div class="stepbox">
													<div class="dot"></div>
													<div class="line"></div>
												</div>
												<div class="contbox">
													<p class="title">일정 타이틀</p>
													<div class="info">
														<p class="infotxt">
															<img src="<?php echo $path ?>img/ic_min_time.png" alt="" class="icon">
															<span class="txt">60분 소요</span>
														</p>
													</div>
													<div class="descbox">
														<p class="desc">
															일정에 대한 설명입니다. 일정에 대한 설명입니다.
														</p>
													</div>
												</div>
												<div class="imgbox">
													<img src="<?php echo $path ?>img/prd_view_pic3.jpg" alt="" class="img">
												</div>
											</div>
											<div class="item">
												<div class="stepbox">
													<div class="dot"></div>
													<div class="line"></div>
												</div>
												<div class="contbox">
													<p class="title">일정 타이틀</p>
													<div class="info">
														<p class="infotxt">
															<img src="<?php echo $path ?>img/ic_min_time.png" alt="" class="icon">
															<span class="txt">30분 소요</span>
														</p>
													</div>
													<div class="descbox">
														<p class="desc">
															일정에 대한 설명입니다. 일정에 대한 설명입니다.
														</p>
													</div>
												</div>
												<div class="imgbox">
													<img src="<?php echo $path ?>img/prd_view_pic4.jpg" alt="" class="img">
												</div>
											</div>
											<div class="item">
												<div class="stepbox">
													<div class="dot"></div>
													<div class="line"></div>
												</div>
												<div class="contbox">
													<p class="title">일정 타이틀</p>
													<div class="info">
														<p class="infotxt">
															<img src="<?php echo $path ?>img/ic_min_time.png" alt="" class="icon">
															<span class="txt">20분 소요</span>
														</p>
													</div>
													<div class="descbox">
														<p class="desc">
															일정에 대한 설명입니다. 일정에 대한 설명입니다.
														</p>
													</div>
												</div>
												<div class="imgbox">
													<img src="<?php echo $path ?>img/prd_view_pic5.jpg" alt="" class="img">
												</div>
											</div>
										</div>	
									</div>
								
									<div class="vc_box vc_box3">
										<div class="vc_titbox">
											<p class="vc_title">서비스 포함/불포함</p>
										</div>
										<div class="vc_contbox">
											<div class="item">
												<div class="titbox">
													<img src="<?php echo $path ?>img/ic_circle_icon1.png" alt="" class="icon">
													<p class="tit">서비스 포함</p>
												</div>
												<div class="descbox">
													<p class="dot_txt">
														야경불꽃크루즈 탑승권
													</p>
													<p class="dot_txt">
														여수 해상 야경투어
													</p>
													<p class="dot_txt">
														선상 불꽃쇼 관람
													</p>
												</div>
											</div>
											<div class="item">
												<div class="titbox">
													<img src="<?php echo $path ?>img/ic_circle_icon2.png" alt="" class="icon">
													<p class="tit">서비스 불포함</p>
												</div>
												<div class="descbox">
													<p class="dot_txt">
														선내 식음료 비용
													</p>
													<p class="dot_txt">
														개인 경비
													</p>
													<p class="dot_txt">
														승선장까지의 교통비
													</p>
												</div>
											</div>
										</div>									
									</div>
								</section>
								
								<section id="Policy" class="vc_sec vc_sec_policy">	
									<div class="vc_box vc_box1">
										<div class="vc_titbox">
											<p class="vc_title">취소/환불 규정</p>
										</div>
										<div class="vc_contbox">
											<p class="dot_txt">
												개인적인 사정으로 티켓&투어 예약 취소 시 <br>
												- 승선일 <span class="bold">1일 전 17시 이전 취소 : 100% 환불</span> <br>
												- 승선일 <span class="bold">1일 전 17시 이후 및 당일 취소 : 50% 환불</span> <br>
											</p>
											<p class="dot_txt">
												<span class="bold">기상악화 및 선사 사정으로 운항이 취소되는 경우 전액 환불됩니다</span>
											</p>
											<p class="dot_txt">
												<span class="bold">우천 시에도 정상 운항하며, 개인적인 취소 요청은 환불규정에 따라 처리됩니다</span>
											</p>
											<p class="dot_txt">
												예약 변경 시에도 동일한 환불규정이 적용됩니다
											</p>
											<p class="dot_txt">
												승선 당일 날짜, 시간 및 인원 변경은 불가합니다
											</p>
											<p class="dot_txt">
												유선 예약 취소 및 변경은 09:00~17:00까지 가능합니다
											</p>
											<p class="dot_txt">
												업무시간 이후 신청 건은 다음 날 처리됩니다
											</p>
											<p class="dot_txt">
												이벤트 상품은 별도의 환불규정이 적용됩니다
											</p>
											<p class="dot_txt">
												예약 및 취소 문의 : 1833-5880
											</p>
										</div>
									</div>

									<div class="vc_box vc_box2">
										<div class="vc_titbox">
											<p class="vc_title">주의사항</p>
										</div>
										<div class="vc_contbox">
											<p class="dot_txt">
												예약자 정보와 연락처를 정확하게 입력해 주세요
											</p>
											<p class="dot_txt">
												승선자 전원 신분증 원본을 반드시 지참해 주세요
											</p>
											<p class="dot_txt">
												아동 및 미성년자도 신분 확인 서류를 지참해야 합니다
											</p>
											<p class="dot_txt">
												출항 30분 전까지 매표소에 도착해 주세요
											</p>
											<p class="dot_txt">
												신분증 미지참으로 승선하지 못한 경우 환불이 불가합니다
											</p>
											<p class="dot_txt">
												기상 및 선박 상황에 따라 운항시간과 코스가 변경될 수 있습니다
											</p>
											<p class="dot_txt">
												외부 음식물 반입은 불가합니다
											</p>
											<p class="dot_txt">
												반려동물 동반 승선 시 이동가방 또는 케이지가 필요합니다
											</p>
											<p class="dot_txt">
												선내 별도의 지정 좌석은 없습니다
											</p>
											<p class="dot_txt">
												안전한 항해를 위해 승무원의 안내에 따라 주세요
											</p>
										</div>
									</div>	
								</section>
								
								<section id="Map" class="vc_sec vc_sec_map">	
									<div class="vc_box">
										<div class="vc_titbox">
											<p class="vc_title">승선장소</p>
										</div>
										<div class="vc_contbox">
											<div class="mapbox">
												<iframe src="https://www.google.com/maps/embed?pb=!1m5!3m3!1m2!1s0x356dd92662ade315%3A0x848853334e1f26eb!2z7Jes7IiY7J207IKs67aA7YGs66Oo7KaI!5e0!3m2!1sko!2skr!4v1796836992287!5m2!1sko!2skr" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
											</div>
											<div class="txtbox">
												<p class="title">전라남도 여수시 돌산읍 돌산로 3617-18</p>
												<div class="infobox">
													<div class="item">
														<img src="<?php echo $path ?>img/ic_map_icon1.png" alt="" class="icon">
														<p class="tit">고객센터</p>
														<p class="txt">1833-5880</p>
													</div>
													<div class="item">
														<img src="<?php echo $path ?>img/ic_map_icon2.png" alt="" class="icon">
														<p class="tit">현장전화</p>
														<p class="txt">1588-0890</p>
													</div>
													<div class="item">
														<img src="<?php echo $path ?>img/ic_map_icon2.png" alt="" class="icon">
														<p class="tit">단체문의</p>
														<p class="txt">061-644-2000</p>
													</div>
												</div>
											</div>
										</div>
									</div>
								</section>
								
								<section id="Review" class="vc_sec vc_sec_review">
									<div class="vc_box vc_box1">
										<div class="vc_titbox">
											<p class="vc_title">리뷰</p>
											<button type="button" class="button typeA auto rv_write_btn" onclick="rv_write_popup()">리뷰 작성</button>
										</div>
										<div class="vc_contbox">
											<div class="rv_top">
												<div class="item">
													<p class="rv_tit">만족도</p>
													<div class="rv_cont1">
														<span class="star"></span>
														<p class="rv_txt">
															<span class="bold">4.6</span>
															<span>/</span>
															<span>5</span>
														</p>
													</div>
												</div>
												<div class="line"></div>
												<div class="item">
													<p class="rv_tit">리뷰 개수</p>
													<div class="rv_cont2">
														<p class="rv_txt"><span class="bold">3</span></p>
													</div>
												</div>
												<div class="line"></div>
												<div class="item">
													<div class="rv_cont3">
														<div class="barwrap">
															<div class="barbox">
																<div class="bar" style="height: 40px;"></div>
															</div>
															<p class="txt">5점</p>
														</div>
														<div class="barwrap">
															<div class="barbox">
																<div class="bar" style="height: 30px;"></div>
															</div>
															<p class="txt">4점</p>
														</div>
														<div class="barwrap">
															<div class="barbox">
																<div class="bar" style="height: 20px;"></div>
															</div>
															<p class="txt">3점</p>
														</div>
														<div class="barwrap">
															<div class="barbox">
																<div class="bar" style="height: 20px;"></div>
															</div>
															<p class="txt">2점</p>
														</div>
														<div class="barwrap">
															<div class="barbox">
																<div class="bar" style="height: 0px;"></div>
															</div>
															<p class="txt">1점</p>
														</div>
													</div>
												</div>
											</div>
											<div class="rv_photo">
												<div class="swiper rv_photo_swiper">
													<div class="swiper-wrapper">
														<div class="swiper-slide item">
															<img src="<?php echo $path ?>img/prd_view_pic1.jpg" alt="" class="img">
															<div class="hover">
																<span class="icon"></span>
																<span class="txt">더보기</span>
															</div>
														</div>
														<div class="swiper-slide item">
															<img src="<?php echo $path ?>img/prd_view_pic2.jpg" alt="" class="img">
															<div class="hover">
																<span class="icon"></span>
																<span class="txt">더보기</span>
															</div>
														</div>
														<div class="swiper-slide item">
															<img src="<?php echo $path ?>img/prd_view_pic3.jpg" alt="" class="img">
															<div class="hover">
																<span class="icon"></span>
																<span class="txt">더보기</span>
															</div>
														</div>
														<div class="swiper-slide item">
															<img src="<?php echo $path ?>img/prd_view_pic4.jpg" alt="" class="img">
															<div class="hover">
																<span class="icon"></span>
																<span class="txt">더보기</span>
															</div>
														</div>
														
														<div class="swiper-slide item">
															<img src="<?php echo $path ?>img/prd_view_pic1.jpg" alt="" class="img">
															<div class="hover">
																<span class="icon"></span>
																<span class="txt">더보기</span>
															</div>
														</div>
														<div class="swiper-slide item">
															<img src="<?php echo $path ?>img/prd_view_pic2.jpg" alt="" class="img">
															<div class="hover">
																<span class="icon"></span>
																<span class="txt">더보기</span>
															</div>
														</div>
														<div class="swiper-slide item">
															<img src="<?php echo $path ?>img/prd_view_pic3.jpg" alt="" class="img">
															<div class="hover">
																<span class="icon"></span>
																<span class="txt">더보기</span>
															</div>
														</div>
														<div class="swiper-slide item">
															<img src="<?php echo $path ?>img/prd_view_pic4.jpg" alt="" class="img">
															<div class="hover">
																<span class="icon"></span>
																<span class="txt">더보기</span>
															</div>
														</div>

														<div class="swiper-slide item">
															<img src="<?php echo $path ?>img/prd_view_pic1.jpg" alt="" class="img">
															<div class="hover">
																<span class="icon"></span>
																<span class="txt">더보기</span>
															</div>
														</div>
														<div class="swiper-slide item">
															<img src="<?php echo $path ?>img/prd_view_pic2.jpg" alt="" class="img">
															<div class="hover">
																<span class="icon"></span>
																<span class="txt">더보기</span>
															</div>
														</div>
														<div class="swiper-slide item">
															<img src="<?php echo $path ?>img/prd_view_pic3.jpg" alt="" class="img">
															<div class="hover">
																<span class="icon"></span>
																<span class="txt">더보기</span>
															</div>
														</div>
														<div class="swiper-slide item">
															<img src="<?php echo $path ?>img/prd_view_pic4.jpg" alt="" class="img">
															<div class="hover">
																<span class="icon"></span>
																<span class="txt">더보기</span>
															</div>
														</div>
														
													</div>			
												</div>
											</div>
											<div class="rv_list">
												<div class="titbox">
													<div class="leftbox">		
														<p class="total">
															Total
															<span class="num">3</span>
														</p>	
													</div>
													<div class="rightbox">
														<div class="switch_box">
															<input type="checkbox" class="input_switch" id="reviewPhoto">
															<label for="reviewPhoto" class="label_switch">포토 리뷰</label>
														</div>
														<div class="select_box">
															<select id="reviewSort_select" class="select sort_select">
																<option value="popular">추천순</option>
																<option value="latest">최신순</option>
																<option value="high_rate">평점 높은순</option>
																<option value="low_rate">평점 낮은순</option>
															</select>
														</div>
													</div>
												</div>
												<div class="contbox">
													<div class="rv_card">
														<div class="card_cont">
															<div class="topbox">
																<div class="rate">
																	<span class="star on"></span>
																	<span class="star on"></span>
																	<span class="star on"></span>
																	<span class="star on"></span>
																	<span class="star on"></span>
																</div>
																<div class="name">
																	<p class="tit">홍길동</p>
																	<p class="date">2026.12.01</p>
																</div>
															</div>
															<div class="content">
																<div class="txtbox">
																	<div class="text">
																		테스트 리뷰입니다. 테스트 리뷰입니다. 테스트 리뷰입니다. 테스트 리뷰입니다. 테스트 리뷰입니다. 테스트 리뷰입니다. 테스트 리뷰입니다. 테스트 리뷰입니다. 테스트 리뷰입니다. 테스트 리뷰입니다. 테스트 리뷰입니다. 테스트 리뷰입니다. 테스트 리뷰입니다. 테스트 리뷰입니다. 테스트 리뷰입니다. 테스트 리뷰입니다. 테스트 리뷰입니다. 테스트 리뷰입니다. 테스트 리뷰입니다. 테스트 리뷰입니다. 테스트 리뷰입니다. 테스트 리뷰입니다. 테스트 리뷰입니다. 테스트 리뷰입니다. 테스트 리뷰입니다. 테스트 리뷰입니다. 테스트 리뷰입니다. 테스트 리뷰입니다. 테스트 리뷰입니다. 테스트 리뷰입니다. 테스트 리뷰입니다. 테스트 리뷰입니다. 테스트 리뷰입니다. 테스트 리뷰입니다. 테스트 리뷰입니다. 테스트 리뷰입니다. 테스트 리뷰입니다. 테스트 리뷰입니다. 테스트 리뷰입니다. 테스트 리뷰입니다. 테스트 리뷰입니다. 
																	</div>
																	<button type="button" class="review_more">
																		<span class="txt">더보기</span>
																		<span class="icon"></span>
																	</button>
																</div>
																<div class="imgbox">
																	<img src="<?php echo $path ?>img/prd_view_pic1.jpg" alt="" class="img">
																	<img src="<?php echo $path ?>img/prd_view_pic2.jpg" alt="" class="img">
																</div>
															</div>
														</div>
													</div>
													<div class="rv_card">
														<div class="card_cont">
															<div class="topbox">
																<div class="rate">
																	<span class="star on"></span>
																	<span class="star on"></span>
																	<span class="star on"></span>
																	<span class="star on"></span>
																	<span class="star on"></span>
																</div>
																<div class="name">
																	<p class="tit">홍길동</p>
																	<p class="date">2026.12.01</p>
																</div>
															</div>
															<div class="content">
																<div class="txtbox">
																	<div class="text">
																		테스트 리뷰입니다. 테스트 리뷰입니다. 테스트 리뷰입니다.   <br>
																		테스트 리뷰입니다. 테스트 리뷰입니다. 테스트 리뷰입니다. 
																	</div>
																</div>
																<div class="imgbox">
																	<img src="<?php echo $path ?>img/prd_view_pic3.jpg" alt="" class="img">
																</div>
															</div>
														</div>
													</div>
													<div class="rv_card">
														<div class="card_cont">
															<div class="topbox">
																<div class="rate">
																	<span class="star on"></span>
																	<span class="star on"></span>
																	<span class="star on"></span>
																	<span class="star on"></span>
																	<span class="star on"></span>
																</div>
																<div class="name">
																	<p class="tit">홍길동</p>
																	<p class="date">2026.12.01</p>
																</div>
															</div>
															<div class="content">
																<div class="txtbox">
																	<div class="text">
																		테스트 리뷰입니다. 테스트 리뷰입니다. 테스트 리뷰입니다.  
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>									
											</div>
											<div class="pagination">
												<button type="button" class="page page_btn prev"></button>
												<a href="" class="page page_link active">1</a>
												<a href="" class="page page_link">2</a>
												<span class="page page_ellipsis">...</span>
												<a href="" class="page page_link">9</a>
												<a href="" class="page page_link">10</a>
												<button type="button" class="page page_btn next"></button>
											</div>
										</div>	
									</div>

									<div class="vc_box vc_box2">
										<div class="vc_titbox">
											<p class="vc_title">이런 상품은 어떠세요?</p>
										</div>
										<div class="vc_contbox">
											<div class="slidebox prd_slidebox">
												<div class="swiper prd_swiper">
													<div class="swiper-wrapper">
														<a href="<?php echo $path ?>reservation/view.php" class="swiper-slide item">
															<div class="imgbox">
																<img src="<?php echo $path ?>img/prd_pic1.jpg" alt="" class="img">
															</div>
															<div class="txtbox">
																<div class="titbox">
																	<p class="tit">야경불꽃크루즈</p>
																</div>
																<div class="pricebox">
																	<p class="price">18,000원</p>
																	<p class="ori">38,000원</p>
																</div>
																<div class="detailbox">
																	<div class="de_item">
																		<img src="<?php echo $path ?>img/prd_rate.png" alt="" class="icon">
																		<span class="txt">5.0</span>
																	</div>
																	<div class="de_item">
																		<img src="<?php echo $path ?>img/prd_talk.png" alt="" class="icon">
																		<span class="txt">13,463</span>
																	</div>
																</div>
																<div class="badgebox">
																	<span class="badge typeB">NEW</span>
																	<span class="badge typeC">HOT</span>
																	<span class="badge typeD">BEST</span>
																	<span class="badge typeA">TOUR</span>
																	<span class="badge typeE">TICKET</span>
																</div>
															</div>
														</a>
														<a href="<?php echo $path ?>reservation/view.php" class="swiper-slide item">
															<div class="imgbox">
																<img src="<?php echo $path ?>img/prd_pic2.jpg" alt="" class="img">
															</div>
															<div class="txtbox">
																<div class="titbox">
																	<p class="tit">낭만밤바다크루즈</p>
																</div>
																<div class="pricebox">
																	<p class="price">21,000원</p>
																	<p class="ori">28,500원</p>
																</div>
																<div class="detailbox">
																	<div class="de_item">
																		<img src="<?php echo $path ?>img/prd_rate.png" alt="" class="icon">
																		<span class="txt">5.0</span>
																	</div>
																	<div class="de_item">
																		<img src="<?php echo $path ?>img/prd_talk.png" alt="" class="icon">
																		<span class="txt">13,463</span>
																	</div>
																</div>
																<div class="badgebox">
																	<span class="badge typeB">NEW</span>
																	<span class="badge typeC">HOT</span>
																	<span class="badge typeD">BEST</span>
																	<span class="badge typeA">TOUR</span>
																	<span class="badge typeE">TICKET</span>
																</div>
															</div>
														</a>
														<a href="<?php echo $path ?>reservation/view.php" class="swiper-slide item">
															<div class="imgbox">
																<img src="<?php echo $path ?>img/prd_pic3.jpg" alt="" class="img">
															</div>
															<div class="txtbox">
																<div class="titbox">
																	<p class="tit">해상관광크루즈</p>
																</div>
																<div class="pricebox">
																	<p class="price">21,000원</p>
																	<p class="ori">23,500원</p>
																</div>
																<div class="detailbox">
																	<div class="de_item">
																		<img src="<?php echo $path ?>img/prd_rate.png" alt="" class="icon">
																		<span class="txt">5.0</span>
																	</div>
																	<div class="de_item">
																		<img src="<?php echo $path ?>img/prd_talk.png" alt="" class="icon">
																		<span class="txt">13,463</span>
																	</div>
																</div>
																<div class="badgebox">
																	<span class="badge typeB">NEW</span>
																	<span class="badge typeC">HOT</span>
																	<span class="badge typeD">BEST</span>
																	<span class="badge typeA">TOUR</span>
																	<span class="badge typeE">TICKET</span>
																</div>
															</div>
														</a>

														<a href="<?php echo $path ?>reservation/view.php" class="swiper-slide item">
															<div class="imgbox">
																<img src="<?php echo $path ?>img/prd_pic1.jpg" alt="" class="img">
															</div>
															<div class="txtbox">
																<div class="titbox">
																	<p class="tit">야경불꽃크루즈</p>
																</div>
																<div class="pricebox">
																	<p class="price">18,000원</p>
																	<p class="ori">38,000원</p>
																</div>
																<div class="detailbox">
																	<div class="de_item">
																		<img src="<?php echo $path ?>img/prd_rate.png" alt="" class="icon">
																		<span class="txt">5.0</span>
																	</div>
																	<div class="de_item">
																		<img src="<?php echo $path ?>img/prd_talk.png" alt="" class="icon">
																		<span class="txt">13,463</span>
																	</div>
																</div>
																<div class="badgebox">
																	<span class="badge typeB">NEW</span>
																	<span class="badge typeC">HOT</span>
																	<span class="badge typeD">BEST</span>
																	<span class="badge typeA">TOUR</span>
																	<span class="badge typeE">TICKET</span>
																</div>
															</div>
														</a>
														<a href="<?php echo $path ?>reservation/view.php" class="swiper-slide item">
															<div class="imgbox">
																<img src="<?php echo $path ?>img/prd_pic2.jpg" alt="" class="img">
															</div>
															<div class="txtbox">
																<div class="titbox">
																	<p class="tit">낭만밤바다크루즈</p>
																</div>
																<div class="pricebox">
																	<p class="price">21,000원</p>
																	<p class="ori">28,500원</p>
																</div>
																<div class="detailbox">
																	<div class="de_item">
																		<img src="<?php echo $path ?>img/prd_rate.png" alt="" class="icon">
																		<span class="txt">5.0</span>
																	</div>
																	<div class="de_item">
																		<img src="<?php echo $path ?>img/prd_talk.png" alt="" class="icon">
																		<span class="txt">13,463</span>
																	</div>
																</div>
																<div class="badgebox">
																	<span class="badge typeB">NEW</span>
																	<span class="badge typeC">HOT</span>
																	<span class="badge typeD">BEST</span>
																	<span class="badge typeA">TOUR</span>
																	<span class="badge typeE">TICKET</span>
																</div>
															</div>
														</a>
														<a href="<?php echo $path ?>reservation/view.php" class="swiper-slide item">
															<div class="imgbox">
																<img src="<?php echo $path ?>img/prd_pic3.jpg" alt="" class="img">
															</div>
															<div class="txtbox">
																<div class="titbox">
																	<p class="tit">해상관광크루즈</p>
																</div>
																<div class="pricebox">
																	<p class="price">21,000원</p>
																	<p class="ori">23,500원</p>
																</div>
																<div class="detailbox">
																	<div class="de_item">
																		<img src="<?php echo $path ?>img/prd_rate.png" alt="" class="icon">
																		<span class="txt">5.0</span>
																	</div>
																	<div class="de_item">
																		<img src="<?php echo $path ?>img/prd_talk.png" alt="" class="icon">
																		<span class="txt">13,463</span>
																	</div>
																</div>
																<div class="badgebox">
																	<span class="badge typeB">NEW</span>
																	<span class="badge typeC">HOT</span>
																	<span class="badge typeD">BEST</span>
																	<span class="badge typeA">TOUR</span>
																	<span class="badge typeE">TICKET</span>
																</div>
															</div>
														</a>
													</div>
												</div>
												<div class="swiper-button-prev prev_btn"></div>      
												<div class="swiper-button-next next_btn"></div>
											</div>
										</div>	
									</div>
								</section>
							</div>
						</div>
					</div>
					<div class="side_area pr_result">
						<div class="mob_side_box">
							<div class="btnbox">
								<a href="#Options" class="button typeA before select_btn">예약하기</a>
								<button type="button" class="button typeB after opt_btn">옵션확인</button>
								<a href="<?php echo $path ?>reservation/reservation.php" type="button" class="button typeA after reserve_btn">94,000원 예약하기</a>
							</div>				
						</div>
						<div class="side_box">
							<div class="sns_box">
								<button type="button" class="sns_btn share_btn"></button>
								<a href="#Map" type="button" class="sns_btn map_btn"></a>
							</div>
							<div class="quantity_box">
								<div class="item">
									<div class="txtbox">
										<p class="tit">
											대인<span class="small">(12세 이상)</span>
										</p>
										<p class="price">38,000원</p>
									</div>
									<div class="control_box ver2">
										<button type="button" class="input_control input_minus"></button>
										<input type="text" class="input_count" value="2">
										<button type="button" class="input_control input_plus"></button>				
									</div>	
								</div>	
								<div class="item">
									<div class="txtbox">
										<p class="tit">소인</p>
										<p class="price">18,000원</p>
									</div>
									<div class="control_box ver2">
										<button type="button" class="input_control input_minus"></button>
										<input type="text" class="input_count" value="1">
										<button type="button" class="input_control input_plus"></button>				
									</div>	
								</div>	
							</div>	
							<div class="info_box">
								<div class="item">
									<p class="tit">탑승일 </p>
									<p class="desc">2026년 01월 16일</p>
								</div>
								<div class="item">
									<p class="tit">탑승권</p>
									<p class="desc">야경불꽃크루즈 탑승권</p>
								</div>
								<div class="item">
									<p class="tit">탑승 인원</p>
									<p class="desc">3명 (대인 2명/소인 1명)</p>
								</div>		
								<div class="total">
									<p class="tit">총 금액</p>
									<p class="price">94,000원</p>
								</div>
							</div>	
							<div class="btnbox">
								<a href="#Options" class="button typeB date_btn">출항일정 선택</a>
								<button type="button" class="button typeB opt_btn">옵션수정</button>
								<a href="<?php echo $path ?>reservation/reservation.php" type="button" class="button typeA reserve_btn">예약하기</a>
							</div>				
						</div>				
					</div>
				</div>
			</section>
			
        </div>


    	<?php include $path."common/mob_nav.php" ?> <!-- 모바일 노출 -->

    	<?php include $path."common/footer.php" ?>


    	<?php include $path."reservation/gallery_popup.php" ?>

    	<?php include $path."reservation/rv_write_popup.php" ?>

    	<?php include $path."reservation/rv_photo_modal.php" ?>

    	<?php include $path."reservation/share_popup.php" ?>

    	<?php include $path."reservation/detailOption_popup.php" ?> <!-- 모바일 노출 -->
		
    </div>


    <!-- JS -->
    <script src="<?php echo $path ?>js/common.js"></script>


</body>

</html>