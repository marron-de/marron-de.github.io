<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php include "../script.php" ?>

</head>

<body>


    <div class="wrap cruise_wrap">     


    	<?php include $path."common/header.php" ?>

    	<?php include $path."common/fixed_nav.php" ?>

    	<?php include $path."common/navbox.php" ?>


		<!-- container -->
		<div class="container">

			<div class="sub_topbanner">
				<div class="banner">
					<p class="sub">The Cruises</p>
					<p class="tit">상품안내</p>
				</div>
				<div class="breadcrumb_box inner2">
					<div class="breadcrumb">
						<a href="<?php echo $path ?>index.php" class="home"></a>
						<span class="bar"></span>
						<div class="catebox">
							<button type="button" class="catetit cate_btn">
								<span class="txt">상품안내</span>
								<span class="arrow"></span>
							</button>
							<div class="popup cate_popup">
								<div class="linkbox">
									<a href="<?php echo $path ?>company/about.php" class="link">이사부소개</a>
									<a href="<?php echo $path ?>cruise/cruise1.php" class="link on">상품안내</a>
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
								<span class="txt">불꽃투어+예술랜드</span>
								<span class="arrow"></span>
							</button>
							<div class="popup cate_popup">
								<div class="linkbox">
									<a href="<?php echo $path ?>cruise/cruise1.php" class="link">야경불꽃크루즈</a>
									<a href="<?php echo $path ?>cruise/cruise2.php" class="link">낭만밤바다크루즈</a>
									<a href="<?php echo $path ?>cruise/cruise3.php" class="link">해상관광크루즈</a>
									<a href="<?php echo $path ?>cruise/cruise4.php" class="link on">불꽃투어+예술랜드</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- <div class="cre_tabwrap inner2">
				<div class="swiper tab_swiper" data-index="3" data-gappc="24" data-gapmob="16">
					<div class="swiper-wrapper">
						<div class="swiper-slide">
							<a href="<?php echo $path ?>cruise/cruise1.php" class="link">야경불꽃크루즈</a>
						</div>
						<div class="swiper-slide">
							<a href="<?php echo $path ?>cruise/cruise2.php" class="link">낭만밤바다크루즈</a>
						</div>
						<div class="swiper-slide">
							<a href="<?php echo $path ?>cruise/cruise3.php" class="link">해상관광크루즈</a>
						</div>
						<div class="swiper-slide active">
							<a href="<?php echo $path ?>cruise/cruise4.php" class="link">불꽃투어+예술랜드</a>
						</div>
					</div>
				</div>
			</div> -->
			
			<section class="sub_section cru_sec cru_sec1">
				<div class="inner2">
					<div class="sub_titbox">
						<p class="s_txt1">FIREWORKS & ART LAND PACKAGE</p>
						<p class="s_txt2">불꽃투어+예술랜드</p>
					</div>
					<div class="contbox">
						<div class="ban_cont">
							<div class="imgbox">
								<img src="<?php echo $path ?>img/cru4_ban1.jpg" alt="" class="img">
								<img src="<?php echo $path ?>img/cru4_ban2.jpg" alt="" class="img">
							</div>
						</div>
						<div class="note_cont">
							<p class="tit">운항 안내</p>
							<p class="desc">
								<span class="bold">※ 구매 전 반드시 확인해 주세요 ※</span>
								<br>
								<span class="point">
								- 본 패키지 상품은 이사부크루즈 야경불꽃투어 상품에만 해당됩니다 (*야경투어/주간투어는 해당사항 없음) <br>
								- 승선 당일 크루즈 매표소에서 발권 시 , 여수예술 랜드 지류 티켓을 직접 수령하셔야 합니다. <br>
								- 패키지의 환불규정은 불꽃투어(단품)의 환불규정과 동일합니다. (취소/변경/환불 불가) <br>
								- 이사부크루즈 불꽃투어에 대해 자세한 내용이 궁금하시면 불꽃투어 탭을 통해서 확인해 주세요.
								</span>
								<br><br>

								<span class="bold">이사부크루즈 야경불꽃투어 안내</span>
								<br>
								- 승선자 전원 신분증은 원본으로 지참하셔야합니다. <br>
								- 아동 및 미성년자는 등/초본, 가족관계증명서 등 신분 서류는 지참하셔야 합니다. <br>
								- 복사본 or 핸드폰에 찍은 것은 인정 불가 <br>
								- 출항시간 30분 전까지 매표소에 반드시 도착하셔야 합니다. <br>
								- 운항 일정은 기상상황, 모객부족 및 선사 사정등에 따라 취소 또는 변경될 수 있습니다.
								<br><br>

								<span class="bold">여수 예술랜드 안내</span> 
								<br>
								- 예술랜드는 불꽃투어 이용 하신 후, 다음 날 부터 사용이 가능합니다 <br>
								- 예술랜드 유효기간: 수령 일로부터 ~ 2027년 12월 31일까지 사용 가능							
								<br><br>
								- 예술랜드 지류 티켓을 수령하셨다면, 취소 및 환불이 불가합니다 <br>
								- 지류 티켓을 분실하셨을 경우 재 발행 및 환불이 불가합니다 <br><br>
								- 예술랜드는 강풍, 우천 등 기상 상황에 따라 안전을 위해서 운행이 중단될 수 있습니다 <br>
								- 긴급 운행 중단은 고객의 안전을 위한 불가피한 경우에 해당되므로 별도의 보상은 없습니다 <br>
								- 이용 시 대기 시간으로 인한 환불은 불가합니다 <br>
								- 예술랜드의 3가지 패키지 입장권은 당일 사용을 원칙으로 합니다 								
								<br><br>
							</p>
						</div>
					</div>
				</div>
			</section>
			
			<section class="sub_section cru_sec cru_sec3">
				<div class="inner2">
					<div class="sub_titbox">
						<p class="s_txt1">CRUISE FARES</p>
						<p class="s_txt2">이용요금</p>
					</div>
					<div class="contbox">
						<div class="tbl_wrap">
							<div class="tbl_cont">
								<table class="tbl ver2">
									<colgroup>
										<col style="width: 144px;">
										<col style="width: 202px;">
										<col style="width: 266px;">
									</colgroup>
									<thead>
										<tr class="head">
											<th colspan="4">[11월] [PKG] 야경불꽃투어 + 여수예술랜드 패키지</th>
										</tr>
										<tr>
											<th>
												구분 <br> 
												<span class="smpoint">[2026년도 기준]</span>
											</th>
											<th>연령 기준</th>
											<th>패키지 할인가</th>
										</tr>
									</thead>
									<tbody>
										<tr>
											<td data-th="구분">
												<span class="point3">대인</span>
											</td>
											<td data-th="연령 기준">
												중학생이상/경로포함 <br>
												<span class="small">
													(2013년생 이상)
												</span>
											</td>
											<td data-th="패키지 할인가">
												<span class="point2">63,000원</span>
											</td>
										</tr>
										<tr>
											<td data-th="구분">
												<span class="point3">소인</span>
											</td>
											<td data-th="연령 기준">
												25개월이상~초등학생 <br>
												<span class="small">
													(25개월이상~2014년생까지)
												</span>
											</td>
											<td data-th="패키지 할인가">
												<span class="point2">43,000원</span>
											</td>
										</tr>
										<tr>
											<td data-th="구분">
												<span class="point3">영유아</span>
											</td>
											<td data-th="연령 기준">
												25개월 미만
											</td>
											<td data-th="패키지 할인가">
												<span class="point2">무료</span>
											</td>
										</tr>
									</tbody>
								</table>
							</div>
							<div class="tbl_cont">
								<table class="tbl ver2">
									<colgroup>
										<col style="width: 144px;">
										<col style="width: 202px;">
										<col style="width: 266px;">
									</colgroup>
									<thead>
										<tr class="head">
											<th colspan="4">[12월] [PKG] 야경불꽃투어 + 여수예술랜드 패키지</th>
										</tr>
										<tr>
											<th>
												구분 <br> 
												<span class="smpoint">[2026년도 기준]</span>
											</th>
											<th>연령 기준</th>
											<th>패키지 할인가</th>
										</tr>
									</thead>
									<tbody>
										<tr>
											<td data-th="구분">
												<span class="point3">대인</span>
											</td>
											<td data-th="연령 기준">
												중학생이상/경로포함 <br>
												<span class="small">
													(2013년생 이상)
												</span>
											</td>
											<td data-th="패키지 할인가">
												<span class="point2">60,000원</span>
											</td>
										</tr>
										<tr>
											<td data-th="구분">
												<span class="point3">소인</span>
											</td>
											<td data-th="연령 기준">
												25개월이상~초등학생 <br>
												<span class="small">
													(25개월이상~2014년생까지)
												</span>
											</td>
											<td data-th="패키지 할인가">
												<span class="point2">43,000원</span>
											</td>
										</tr>
										<tr>
											<td data-th="구분">
												<span class="point3">영유아</span>
											</td>
											<td data-th="연령 기준">
												25개월 미만
											</td>
											<td data-th="패키지 할인가">
												<span class="point2">무료</span>
											</td>
										</tr>
									</tbody>
								</table>
							</div>
						</div>
					</div>
				</div>
			</section>
			
			<section class="sub_section cru_sec cru_sec4">
				<div class="inner2">
					<div class="sub_titbox">
						<p class="s_txt1">DEPARTURE SCHEDULE</p>
						<p class="s_txt2">출항시간</p>
					</div>
					<div class="contbox">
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
						<div class="notebox">
							<div class="note_item">
								<p class="title">안내사항</p>
								<div class="term_item">
									<p class="desc dot">
										본 연령규정은 만 나이가 아닙니다.
									</p>
									<p class="desc dot">
										여수의 주요관광지를 둘러보실 수 있습니다.
									</p>
									<p class="desc dot point">
										크루즈를 승선하기 위해서는 반드시 신분증 원본 지참하셔야 합니다.(*복사본/핸드폰 찍은거 불가)
									</p>
									<p class="desc dot point">
										아동 및 미성년자도 여권, 가족관계증명서, 등/초본 등 신분서류를 반드시 지참해 주세요.
									</p>
									<p class="desc dot">
										계절, 기상상황 및 선사사정 등에 따라 코스가 변경될 수 있습니다.
									</p>
									<p class="desc dot">
										운항일정은 계절, 기상상황, 모객부족 및 선사사정 등에 따라 취소 또는 변경될 수 있습니다.
									</p>
									<p class="desc dot">
										야경 불꽃크루즈 상품으로 구매를 하셨더라도 계절, 기상상황 및 선사사정 등으로 낭만밤바다크루즈(일반야경투어)/단품으로 변경될 수 있습니다.
									</p>
									<p class="desc dot">
										이 경우 야경불꽃크루즈 상품 취소 후, 낭만밤바다크루즈(일반야경투어)로 재구매를 하셔야 합니다.
									</p>
									<p class="desc dot">
										모객부족 시, 당사 크루즈인 "여수 오션크루즈(엑스포항 소재)"로 대체 운항될 수 있습니다.
									</p>
									<p class="desc dot">
										두 선착장은 승선장 위치가 다르니 필히 유의하시기 바랍니다.
									</p>
									<p class="desc dot">
										온라인예약을 통해 결제하신 후, 현장에서 할인혜택을 위한 환불요청을 불가합니다. (*당사 취소/환불규정 적용)
									</p>
									<p class="desc dot">
										경로, 중고등, 군인, 장애인, 국가유공자 등의 추가 할인 혜택은 없습니다.
									</p>
									<p class="desc dot">
										모든 할인은 중복적용되지 않습니다.
									</p>
									<p class="desc dot">
										온라인예약 후, 승선당일 매표소에서 발권 시 승선신고서 작성 후, 신분증과 함께 제출하셔야 합니다.
									</p>
									<p class="desc dot">
										출항시간 및 일정은 계절, 기상상황 및 선사사정으로 변경 또는 취소될 수 있습니다.
									</p>
									<p class="desc dot">
										야경불꽃크루즈는 일몰시간에 따라 운항시간이 앞당겨질 수 있으니, 최소 출항 30분 전까지는 필히 도착하셔야 합니다.
									</p>
								</div>
							</div>
							<div class="note_item">
								<p class="title">여수 예술랜드 안내</p>
								<div class="term_item">
									<p class="desc dot">
										본 패키지 상품은 이사부크루즈 야경불꽃투어에만 해당되는 패키지 상품입니다.
									</p>
									<p class="desc dot">
										본 패키지 상품은 하나의 상품으로 간주되어 이용일은 취소/변경/환불이 불가합니다.
									</p>
									<p class="desc dot">
										승선 당일 크루즈 매표소에서 발권 시, 예술랜드 지류 티켓을 직접 수령하셔야 합니다.
									</p>
									<p class="desc dot">
										예술랜드는 이사부크루즈 불꽃투어 이용하신 후, 다음 날부터 사용 가능합니다.
									</p>
									<p class="desc dot">
										예술랜드 유효기간: 수령 일로부터 ~ 2027년 12월 31일 까지
									</p>
									<p class="desc dot">
										예술랜드 패키지 입장권(3가지)은 방문 당일 모두 사용하는 것을 원칙으로 합니다.
									</p>
									<p class="desc dot">
										예술랜드 지류 티켓 수령 후에는 취소 및 환불이 불가하며, 분실 시 재발행되지 않습니다.
									</p>
									<p class="desc dot">
										예술랜드 3곳 중에 한 곳이라도 이용하지 못하더라도 차액은 환불되지 않습니다.
									</p>
									<p class="desc dot">
										강풍, 우천 등 기상 상황에 따른 예술랜드 긴급 운행 중단은 안전을 위한 조치이므로 별도의 보상이 제공되지 않습니다.
									</p>
									<p class="desc dot">
										현장 상황에 따라 대기가 발생할 수 있으며, 대기 시간으로 인한 환불은 불가합니다.
									</p>
									<p class="desc dot">
										예술랜드 이용 방법에 대해 자세한 문의가 필요하시면 0507-1493-0022 으로 문의하시기 바랍니다.
									</p>
								</div>
							</div>
						</div>
					</div>
					<div class="m_morebox">
						<a href="<?php echo $path ?>reservation/list.php" class="m_more typeA">
							<span class="txt">크루즈 예약하기</span>
							<span class="arrow"></span>
						</a>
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
		$(".header .h_nav > li").eq(1).addClass("active")
	</script>


</body>

</html>