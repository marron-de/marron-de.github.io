<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php include "../script.php" ?>

</head>

<body class="logged">


    <div class="wrap mypage_wrap">     


    	<?php include $path."common/header_login.php" ?>

    	<?php include $path."common/fixed_nav.php" ?>

    	<?php include $path."common/navbox.php" ?>


		<!-- container -->
		<div class="container">

			<div class="sub_topbanner">
				<div class="banner">
					<p class="sub">My Account</p>
					<p class="tit">마이페이지</p>
				</div>
				<div class="breadcrumb_box inner2">
					<div class="breadcrumb">
						<a href="<?php echo $path ?>index.php" class="home"></a>
						<span class="bar"></span>
						<div class="catebox">
							<button type="button" class="catetit cate_btn">
								<span class="txt">마이페이지</span>
								<span class="arrow"></span>
							</button>
							<div class="popup cate_popup">
								<div class="linkbox">
									<a href="<?php echo $path ?>company/about.php" class="link">이사부소개</a>
									<a href="<?php echo $path ?>cruise/cruise1.php" class="link">상품안내</a>
									<a href="<?php echo $path ?>location/location.php" class="link">승선장소</a>
									<a href="<?php echo $path ?>guide/information.php" class="link">이용안내</a>
									<a href="<?php echo $path ?>community/notice.php" class="link">커뮤니티</a>
									<a href="<?php echo $path ?>reservation/list.php" class="link">예약하기</a>
									<a href="<?php echo $path ?>mypage/bookings.php" class="link on">마이페이지</a>
								</div>
							</div>
						</div>
						<span class="bar"></span>
						<div class="catebox">
							<button type="button" class="catetit cate_btn">
								<span class="txt">예약조회</span>
								<span class="arrow"></span>
							</button>
							<div class="popup cate_popup">
								<div class="linkbox">
									<a href="<?php echo $path ?>mypage/bookings.php" class="link on">예약조회</a>
									<a href="<?php echo $path ?>mypage/profile_edit.php" class="link">회원정보</a>
									<a href="<?php echo $path ?>mypage/profile_delete.php" class="link">회원탈퇴</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<section class="sub_section my_sec">
				<div class="inner mob_inner">
					<div class="sub_titbox">
						<p class="s_txt1">MY BOOKINGS</p>
						<p class="s_txt2">예약조회</p>
					</div>
					<div class="swiper tab_swiper breadcrumb_swiper" data-index="0" data-gappc="24" data-gapmob="8">
						<div class="swiper-wrapper">
							<div class="swiper-slide active">
								<a href="" class="button typeB">전체보기</a>
							</div>
							<div class="swiper-slide">
								<a href="" class="button typeB">결제완료</a>
							</div>
							<div class="swiper-slide">
								<a href="" class="button typeB">결제대기</a>
							</div>
							<div class="swiper-slide">
								<a href="" class="button typeB">사용완료</a>
							</div>
							<div class="swiper-slide">
								<a href="" class="button typeB">취소완료</a>
							</div>
						</div>
					</div>
					<div class="my_reserve">
						<div class="contbox">
							<div class="item">
								<div class="topbox">
									<div class="leftbox">
										<div class="state">
											<span class="badge type_wait">결제대기</span>
											<span class="txt">무통장 입금</span>
										</div>
									</div>
									<div class="rightbox">
										<p class="date">결제일시 :  2026년 12월 04일 11:25AM</p>
									</div>
								</div>
								<div class="prdbox">
									<div class="imgbox">
										<a href="<?php echo $path ?>reservation/view.php" class="link">
											<img src="<?php echo $path ?>img/prd_pic1.jpg" alt="" class="img">
										</a>
									</div>
									<div class="txtbox">
										<p class="title">
											야경불꽃크루즈
										</p>
										<div class="descbox">
											<div class="descitem">
												<p class="tit">대인 2명</p>
												<p class="desc">76,000원</p>
											</div>
											<div class="descitem">
												<p class="tit">소인 1명</p>
												<p class="desc">18,000원</p>
											</div>
											<div class="descitem total">
												<p class="tit">총 상품 금액</p>
												<p class="desc">94,000원</p>
											</div>
										</div>
										<div class="btnbox pc">
											<a href="<?php echo $path ?>reservation/view.php" class="button typeB">상품상세</a>
											<a href="<?php echo $path ?>community/contact.php" class="button typeB">문의하기</a>
											<a href="<?php echo $path ?>reservation/reservation.php" class="button typeA">결제하기</a>
											<button type="button" class="button typeF" onclick="rv_write_popup()">리뷰작성</button>
										</div>
									</div>
								</div>
								<div class="btnbox tablet">
									<a href="<?php echo $path ?>reservation/view.php" class="button typeB">상품상세</a>
									<a href="<?php echo $path ?>community/contact.php" class="button typeB">문의하기</a>
									<a href="<?php echo $path ?>reservation/reservation.php" class="button typeA">결제하기</a>
									<button type="button" class="button typeF" onclick="rv_write_popup()">리뷰작성</button>
								</div>
							</div>
							<div class="item">
								<div class="topbox">
									<div class="leftbox">
										<div class="state">
											<span class="badge type_cancel">취소완료</span>
											<span class="txt">신용카드 취소</span>
										</div>
									</div>
									<div class="rightbox">
										<p class="date">결제일시 :  2026년 12월 04일 11:25AM</p>
									</div>
								</div>
								<div class="prdbox">
									<div class="imgbox">
										<a href="<?php echo $path ?>reservation/view.php" class="link">
											<img src="<?php echo $path ?>img/prd_pic1.jpg" alt="" class="img">
										</a>
									</div>
									<div class="txtbox">
										<p class="title">
											야경불꽃크루즈
										</p>
										<div class="descbox">
											<div class="descitem">
												<p class="tit">대인 2명</p>
												<p class="desc">76,000원</p>
											</div>
											<div class="descitem">
												<p class="tit">소인 1명</p>
												<p class="desc">18,000원</p>
											</div>
											<div class="descitem total">
												<p class="tit">총 상품 금액</p>
												<p class="desc">94,000원</p>
											</div>
										</div>
										<div class="btnbox pc">
											<a href="<?php echo $path ?>reservation/view.php" class="button typeB">상품상세</a>
											<a href="<?php echo $path ?>community/contact.php" class="button typeB">문의하기</a>
											<a href="<?php echo $path ?>reservation/reservation.php" class="button typeA">결제하기</a>
											<button type="button" class="button typeF" onclick="rv_write_popup()">리뷰작성</button>
										</div>
									</div>
								</div>
								<div class="btnbox tablet">
									<a href="<?php echo $path ?>reservation/view.php" class="button typeB">상품상세</a>
									<a href="<?php echo $path ?>community/contact.php" class="button typeB">문의하기</a>
									<button type="button" class="button typeB">취소요청</button>
									<button type="button" class="button typeF" onclick="rv_write_popup()">리뷰작성</button>
								</div>
							</div>
							<div class="item">
								<div class="topbox">
									<div class="leftbox">
										<div class="state">
											<span class="badge type_complete">결제완료</span>
											<span class="txt">신용카드 결제</span>
										</div>
									</div>
									<div class="rightbox">
										<p class="date">결제일시 :  2026년 12월 04일 11:25AM</p>
									</div>
								</div>
								<div class="prdbox">
									<div class="imgbox">
										<a href="<?php echo $path ?>reservation/view.php" class="link">
											<img src="<?php echo $path ?>img/prd_pic1.jpg" alt="" class="img">
										</a>
									</div>
									<div class="txtbox">
										<p class="title">
											야경불꽃크루즈
										</p>
										<div class="descbox">
											<div class="descitem">
												<p class="tit">대인 2명</p>
												<p class="desc">76,000원</p>
											</div>
											<div class="descitem">
												<p class="tit">소인 1명</p>
												<p class="desc">18,000원</p>
											</div>
											<div class="descitem total">
												<p class="tit">총 상품 금액</p>
												<p class="desc">94,000원</p>
											</div>
										</div>
										<div class="btnbox pc">
											<a href="<?php echo $path ?>reservation/view.php" class="button typeB">상품상세</a>
											<a href="<?php echo $path ?>community/contact.php" class="button typeB">문의하기</a>
											<a href="<?php echo $path ?>reservation/reservation.php" class="button typeA">결제하기</a>
											<button type="button" class="button typeF" onclick="rv_write_popup()">리뷰작성</button>
										</div>
									</div>
								</div>
								<div class="btnbox tablet">
									<a href="<?php echo $path ?>reservation/view.php" class="button typeB">상품상세</a>
									<a href="<?php echo $path ?>community/contact.php" class="button typeB">문의하기</a>
									<button type="button" class="button typeB">취소요청</button>
									<button type="button" class="button typeF" onclick="rv_write_popup()">리뷰작성</button>
								</div>
							</div>
							<div class="item">
								<div class="topbox">
									<div class="leftbox">
										<div class="state">
											<span class="badge type_complete2">사용완료</span>
											<span class="txt">이용완료</span>
										</div>
									</div>
									<div class="rightbox">
										<p class="date">결제일시 :  2026년 12월 04일 11:25AM</p>
									</div>
								</div>
								<div class="prdbox">
									<div class="imgbox">
										<a href="<?php echo $path ?>reservation/view.php" class="link">
											<img src="<?php echo $path ?>img/prd_pic1.jpg" alt="" class="img">
										</a>
									</div>
									<div class="txtbox">
										<p class="title">
											야경불꽃크루즈
										</p>
										<div class="descbox">
											<div class="descitem">
												<p class="tit">대인 2명</p>
												<p class="desc">76,000원</p>
											</div>
											<div class="descitem">
												<p class="tit">소인 1명</p>
												<p class="desc">18,000원</p>
											</div>
											<div class="descitem total">
												<p class="tit">총 상품 금액</p>
												<p class="desc">94,000원</p>
											</div>
										</div>
										<div class="btnbox pc">
											<a href="<?php echo $path ?>reservation/view.php" class="button typeB">상품상세</a>
											<a href="<?php echo $path ?>community/contact.php" class="button typeB">문의하기</a>
											<a href="<?php echo $path ?>reservation/reservation.php" class="button typeA">결제하기</a>
											<button type="button" class="button typeF" onclick="rv_write_popup()">리뷰작성</button>
										</div>
									</div>
								</div>
								<div class="btnbox tablet">
									<a href="<?php echo $path ?>reservation/view.php" class="button typeB">상품상세</a>
									<a href="<?php echo $path ?>community/contact.php" class="button typeB">문의하기</a>
									<button type="button" class="button typeB" disabled>취소요청</button>
									<button type="button" class="button typeF" onclick="rv_write_popup()">리뷰작성</button>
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
			</section>
			
        </div>


    	<?php include $path."common/mob_nav.php" ?> <!-- 모바일 노출 -->

    	<?php include $path."common/footer.php" ?>
		

    	<?php include $path."reservation/rv_write_popup.php" ?>
		
    </div>


    <!-- JS -->
    <script src="<?php echo $path ?>js/common.js"></script>


</body>

</html>