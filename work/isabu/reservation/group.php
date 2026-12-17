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
								<span class="txt">단쳬예약</span>
								<span class="arrow"></span>
							</button>
							<div class="popup cate_popup">
								<div class="linkbox">
									<a href="<?php echo $path ?>reservation/list.php" class="link ">상품예약</a>
									<a href="<?php echo $path ?>reservation/group.php" class="link on">단쳬예약</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<section class="sub_section gr_sec">
				<div class="inner2">
					<div class="sub_titbox">
						<p class="s_txt1">GROUP RESERVATION</p>
						<p class="s_txt2">단체예약</p>
					</div>
					<div class="contbox">
						<div class="contitem">
							<div class="cont_tit">
								<span class="txt">예약 정보</span>
							</div>
							<div class="form_box">
								<div class="form_item input_box">
									<p class="label_text">
										<span class="required">상품 선택</span>
									</p>
									<div class="select_box">
										<select class="select">
											<option value="">상품 선택</option>
											<option value="">상품1</option>
											<option value="">상품2</option>
											<option value="">상품3</option>
										</select>
									</div>
								</div>
								<div class="form_item input_box">
									<p class="label_text">
										<span class="required">행사 선택</span>
									</p>
									<div class="select_box">
										<select class="select">
											<option value="">행사 선택</option>
											<option value="">행사1</option>
											<option value="">행사2</option>
											<option value="">행사3</option>
										</select>
									</div>
								</div>
							</div>
						</div>
						<div class="contitem">
							<div class="cont_tit">
								<span class="txt">탑승객 정보</span>
							</div>
							<div class="form_box">
								<div class="form_item input_box">
									<p class="label_text">
										<span class="required">대표자 이름</span>
									</p>
									<input type="text" class="input_text" placeholder="대표자 이름을 입력해 주세요">
								</div>
								<div class="form_item input_box">
									<p class="label_text">
										<span class="required">대표자 연락처</span>
									</p>
									<input type="text" class="input_text" placeholder="대표자 연락처를 입력해 주세요">
								</div>
								<div class="form_item input_box">
									<p class="label_text">대표자 이메일</p>
									<input type="text" class="input_text" placeholder="이메일을 입력해 주세요">
								</div>
								<div class="form_item input_box">
									<p class="label_text">결제수단</p>
									<div class="select_box">
										<select class="select">
											<option value="">결제수단 선택</option>
											<option value="">사전결제</option>
											<option value="">현장직불</option>
											<option value="">후불</option>
										</select>
									</div>
								</div>
								<div class="form_item input_box">
									<p class="label_text">
										<span class="required">탑승객 정보 파일 첨부</span>
									</p>
									<div class="input_box_file">
										<label for="bo_file1" class="input_text input_name">
											<span class="txt">파일을 첨부해주세요</span>
											<span class="delete"></span>
										</label>
										<input type="file" id="bo_file1" class="input_file" placeholder="파일을 첨부해주세요">
										<a href="<?php echo $path ?>img/logo.png" download="샘플 다운로드" class="sample_btn">샘플 다운로드</a>
									</div>
								</div>
								<div class="form_item input_box">
									<p class="label_text">
										<span class="required">탑승객 승선확인서 파일 첨부</span>
									</p>
									<div class="input_box_file">
										<label for="bo_file2" class="input_text input_name">
											<span class="txt">파일을 첨부해주세요</span>
											<span class="delete"></span>
										</label>
										<input type="file" id="bo_file2" class="input_file" placeholder="파일을 첨부해주세요">
										<a href="<?php echo $path ?>img/logo.png" download="샘플 다운로드" class="sample_btn">샘플 다운로드</a>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="button_box center">
						<button type="button" class="button typeA">예약하기</button>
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