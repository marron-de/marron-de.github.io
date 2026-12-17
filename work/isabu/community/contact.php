<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php include "../script.php" ?>

</head>

<body>


    <div class="wrap cs_wrap">     


    	<?php include $path."common/header.php" ?>

    	<?php include $path."common/fixed_nav.php" ?>

    	<?php include $path."common/navbox.php" ?>


		<!-- container -->
		<div class="container">

			<div class="sub_topbanner">
				<div class="banner">
					<p class="sub">Community</p>
					<p class="tit">커뮤니티</p>
				</div>
				<div class="breadcrumb_box inner2">
					<div class="breadcrumb">
						<a href="<?php echo $path ?>index.php" class="home"></a>
						<span class="bar"></span>
						<div class="catebox">
							<button type="button" class="catetit cate_btn">
								<span class="txt">커뮤니티</span>
								<span class="arrow"></span>
							</button>
							<div class="popup cate_popup">
								<div class="linkbox">
									<a href="<?php echo $path ?>company/about.php" class="link">이사부소개</a>
									<a href="<?php echo $path ?>cruise/cruise1.php" class="link">상품안내</a>
									<a href="<?php echo $path ?>location/location.php" class="link">승선장소</a>
									<a href="<?php echo $path ?>guide/information.php" class="link">이용안내</a>
									<a href="<?php echo $path ?>community/notice.php" class="link on">커뮤니티</a>
									<a href="<?php echo $path ?>reservation/list.php" class="link">예약하기</a>
									<a href="<?php echo $path ?>mypage/bookings.php" class="link">마이페이지</a>
								</div>
							</div>
						</div>
						<span class="bar"></span>
						<div class="catebox">
							<button type="button" class="catetit cate_btn">
								<span class="txt">문의하기</span>
								<span class="arrow"></span>
							</button>
							<div class="popup cate_popup">
								<div class="linkbox">
									<a href="<?php echo $path ?>community/notice.php" class="link">공지사항</a>
									<a href="<?php echo $path ?>community/gallery.php" class="link">갤러리</a>
									<a href="<?php echo $path ?>community/contact.php" class="link on">문의하기</a>
									<a href="<?php echo $path ?>community/faq.php" class="link">자주하는 질문</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<section class="sub_section cs_sec contact">
				<div class="inner2">
					<div class="contbox">
						<div class="leftbox">
							<div class="sub_titbox">
								<p class="s_txt1">CONTACT US</p>
								<p class="s_txt2">문의사항이 있으신가요?</p>
								<p class="s_txt3">문의사항을 남겨주시면 빠르게 회신드리겠습니다.</p>
							</div>
							<div class="infobox">
								<div class="item">
									<i class="ph-duotone ph-headset icon"></i>
									<span class="tit">고객센터</span>
									<span class="txt">1833-5880</span>
								</div>
								<div class="item">
									<i class="ph-duotone ph-phone-call icon"></i>
									<span class="tit">현장전화</span>
									<span class="txt">1588-0890</span>
								</div>
								<div class="item">
									<i class="ph-duotone ph-users-four icon"></i>
									<span class="tit">단체문의</span>
									<span class="txt">061-644-2000</span>
								</div>
							</div>
						</div>
						<div class="rightbox">
							<form class="form_box">
								<div class="form_item input_box full">
									<p class="label_text">성명</p>
									<input type="text" class="input_text" placeholder="성명을 입력해 주세요">
								</div>
								<div class="form_item input_box full">
									<p class="label_text">연락처</p>
									<input type="text" class="input_text" placeholder="연락 가능한 번호를 입력해 주세요">
								</div>
								<div class="form_item input_box full">
									<p class="label_text">이메일</p>
									<input type="text" class="input_text" placeholder="이메일을 입력해 주세요">
								</div>
								<div class="form_item input_box full">
									<p class="label_text">제목</p>
									<input type="text" class="input_text" placeholder="제목을 입력해 주세요">
								</div>
								<div class="form_item input_box full">
									<p class="label_text">내용</p>
									<textarea class="input_text" placeholder="내용을 입력해 주세요"></textarea>
								</div>
							</form>
							<div class="termwrap">
								<ul class="accordion typeC termitem">
									<li class="show">
										<div class="acc_tit">
											<span class="txt">개인정보 수집 및 이용 동의</span>
											<div class="arrow"></div>
										</div>
										<ul class="acc_cont" style="display: block;">
											<li>
												<div class="term_area">
													<div class="term_txtbox">
														<p class="desc">
															'주식회사 여수크루즈'는 (이하 '회사'는) 고객님의 개인정보를 중요시하며, "정보통신망 이용촉진 및 정보보호"에 관한 법률을 준수하고 있습니다. 회사는 개인정보취급방침을 통하여 고객님께서 제공하시는 개인정보가 어떠한 용도와 방식으로 이용되고 있으며, 개인정보보호를 위해 어떠한 조치가 취해지고 있는지 알려드립니다.
															<br><br>
															회사는 개인정보취급방침을 개정하는 경우 웹사이트 공지사항(또는 개별공지)을 통하여 공지할 것입니다.
														</p>
													</div>
													<div class="term_txtbox">
														<p class="title">1. 수집하는 개인정보 항목</p>
														<p class="desc">
															회사는 회원가입, 상담, 서비스 신청 등등을 위해 아래와 같은 개인정보를 수집하고 있습니다. <br>
															ο 수집항목 : 이름 , 생년월일 , 성별 , 로그인ID , 비밀번호 , 비밀번호 질문과 답변 , 자택 전화번호 , 자택 주소 , 휴대전화번호 , 이메일 ,  회사전화번호 , 결혼여부 , 기념일 , 법정대리인정보 , 은행계좌 정보 , 서비스 이용기록 , 접속 로그 , 쿠키 , 접속 IP 정보 , 결제기록 <br>
															ο 개인정보 수집방법 : 홈페이지 , 서면양식 , 전화/팩스를 통한 회원가입 , 경품 행사 응모 , 배송 요청 , 제휴사로부터의 제공 , 생성정보 수집 툴을 통한 수집
														</p>
													</div>
													<div class="term_txtbox">
														<p class="title">2. 개인정보의 수집 및 이용목적</p>
														<p class="desc">
															회사는 수집한 개인정보를 다음의 목적을 위해 활용합니다. <br>
															ο 서비스 제공에 관한 계약 이행 및 서비스 제공에 따른 요금정산 콘텐츠 제공 , 구매 및 요금 결제 , 물품배송 또는 청구지 등 발송 , 금융거래 본인 인증 및 금융 서비스 , 요금추심 <br>
															ο 회원 관리  <br>
															회원제 서비스 이용에 따른 본인확인 , 개인 식별 , 불량회원의 부정 이용 방지와 비인가 사용 방지 , 가입 의사 확인 , 연령확인 , 만14세 미만 아동 개인정보 수집 시 법정 대리인 동의여부 확인 , 불만처리 등 민원처리 , 고지사항 전달 <br>
															ο 마케팅 및 광고에 활용  <br>
															신규 서비스(제품) 개발 및 특화 , 이벤트 등 광고성 정보 전달 , 인구통계학적 특성에 따른 서비스 제공 및 광고 게재 , 접속 빈도 파악 또는 회원의 서비스 이용에 대한 통계
														</p>
													</div>
													<div class="term_txtbox">
														<p class="title">제3. 개인정보의 보유 및 이용기간</p>
														<p class="desc">
															원칙적으로, 개인정보 수집 및 이용목적이 달성된 후에는 해당 정보를 지체 없이 파기합니다. 단, 다음의 정보에 대해서는 아래의 이유로 명시한 기간 동안 보존합니다.
															<br><br>
															보존 항목 : 이름 , 생년월일 , 휴대전화번호 <br>
															보존 근거 : 고객관리 <br>
															보존 기간 : 3년
															<br><br>
															그리고 관계법령의 규정에 의하여 보존할 필요가 있는 경우 회사는 아래와 같이 관계법령에서 정한 일정한 기간 동안 회원정보를 보관합니다. <br>
															표시/광고에 관한 기록 : 6개월 (전자상거래등에서의 소비자보호에 관한 법률) <br>
															계약 또는 청약철회 등에 관한 기록 : 5년 (전자상거래등에서의 소비자보호에 관한 법률) <br>
															대금결제 및 재화 등의 공급에 관한 기록 : 5년 (전자상거래등에서의 소비자보호에 관한 법률) <br>
															소비자의 불만 또는 분쟁처리에 관한 기록 : 3년 (전자상거래등에서의 소비자보호에 관한 법률) <br>
															신용정보의 수집/처리 및 이용 등에 관한 기록 : 3년 (신용정보의 이용 및 보호에 관한 법)
														</p>
													</div>
													<div class="term_txtbox">
														<p class="title">4. 개인정보의 파기절차 및 방법</p>
														<p class="desc">
															회사는 원칙적으로 개인정보 수집 및 이용목적이 달성된 후에는 해당 정보를 지체없이 파기합니다. 파기절차 및 방법은 다음과 같습니다. <br>
															ο 파기절차 회원님이 회원가입 등을 위해 입력하신 정보는 목적이 달성된 후 별도의 DB로 옮겨져(종이의 경우 별도의 서류함) 내부 방침 및 기타 관련 법령에 의한 정보보호 사유에 따라(보유 및 이용기간 참조) 일정 기간 저장된 후 파기되어집니다. <br>
															별도 DB로 옮겨진 개인정보는 법률에 의한 경우가 아니고서는 보유되어지는 이외의 다른 목적으로 이용되지 않습니다. <br>
															ο 파기방법 <br>
															- 전자적 파일형태로 저장된 개인정보는 기록을 재생할 수 없는 기술적 방법을 사용하여 삭제합니다. <br>
															- 종이에 출력된 개인정보는 분쇄기로 분쇄하거나 소각을 통하여 파기합니다.
														</p>
													</div>
													<div class="term_txtbox">
														<p class="title">5. 개인정보 제공</p>
														<p class="desc">
															회사는 이용자의 개인정보를 원칙적으로 외부에 제공하지 않습니다. 다만, 아래의 경우에는 예외로 합니다. <br>
															- 이용자들이 사전에 동의한 경우 <br>
															- 법령의 규정에 의거하거나, 수사 목적으로 법령에 정해진 절차와 방법에 따라 수사기관의 요구가 있는 경우
														</p>
													</div>
													<div class="term_txtbox">
														<p class="title">6. 수집한 개인정보의 위탁</p>
														<p class="desc">
															회사는 고객님의 동의없이 고객님의 정보를 외부 업체에 위탁하지 않습니다. 향후 그러한 필요가 생길 경우, 위탁 대상자와 위탁 업무 내용에 대해 고객님에게 통지하고 필요한 경우 사전 동의를 받도록 하겠습니다.
														</p>
													</div>
													<div class="term_txtbox">
														<p class="title">7. 이용자 및 법정대리인의 권리와 그 행사방법</p>
														<p class="desc">
															이용자 및 법정 대리인은 언제든지 등록되어 있는 자신 혹은 당해 만 14세 미만 아동의 개인정보를 조회하거나 수정할 수 있으며 가입해지를 요청할 수도 있습니다. <br>
															이용자 혹은 만 14세 미만 아동의 개인정보 조회/수정을 위해서는 ‘개인정보변경’(또는 ‘회원정보수정’ 등)을 가입해지(동의철회)를 위해서는 “회원탈퇴”를 클릭 하여 본인 확인 절차를 거치신 후 직접 열람, 정정 또는 탈퇴가 가능합니다. <br>
															혹은 개인정보관리책임자에게 서면, 전화 또는 이메일로 연락하시면 지체없이 조치하겠습니다. <br>
															귀하가 개인정보의 오류에 대한 정정을 요청하신 경우에는 정정을 완료하기 전까지 당해 개인정보를 이용 또는 제공하지 않습니다. 또한 잘못된 개인정보를 제3자 에게 이미 제공한 경우에는 정정 처리결과를 제3자에게 지체없이 통지하여 정정이 이루어지도록 하겠습니다. <br>
															회사는 이용자 혹은 법정 대리인의 요청에 의해 해지 또는 삭제된 개인정보는 “회사 가 수집하는 개인정보의 보유 및 이용기간”에 명시된 바에 따라 처리하고 그 외의 용도로 열람 또는 이용할 수 없도록 처리하고 있습니다.
														</p>
													</div>
													<div class="term_txtbox">
														<p class="title">8. 쿠키(Cookie)를 설치, 운영하고 있는 이용자는 이를 거부할 수 있습니다.</p>
														<p class="desc">
															쿠키는 이용자에게 보다 빠르고 편리한 웹사이트 사용을 지원하고 맞춤형 서비스를 제공하기 위해 사용됩니다. <br>
															ο 쿠키란 무엇일까요? <br>
															쿠키란 웹사이트를 운영하는데 이용되는 서버가 이용자의 브라우저에 보내는 아주 작은 텍스트 파일로서 이용자의 컴퓨터에 저장됩니다. <br>
															ο 쿠키를 왜 사용하나요? <br>
															쿠키를 통해 이용자가 선호하는 설정 등을 저장하여 이용자에게 보다 빠른 웹 환경을 지원하며, 편리한이용을 위해 서비스 개선에 활용합니다. 이를 통해 이용자는 보다 손쉽게 서비스를 이용할 수 있게 됩니다. <br>
															또한 여러 서비스의 접속 빈도, 방문 시간, 각종 이벤트 참여 정도, 방문 회수 등을 분석하여 이용자의 취향과 관심분야를 파악합니다. 이를 바탕으로 광고를 포함한 개인 맞춤형 서비스를 제공합니다. <br>
															ο 쿠키를 수집하지 못하게 거부하고 싶다면? <br>
															이용자는 쿠키 설치에 대한 선택권을 가지고 있습니다. 따라서, 이용자는 웹 브라우저에서 옵션을 설정함으로써 모든 쿠키를 허용하거나, 쿠키가 저장될 때마다 확인을 거치거나, 모든 쿠키의 저장을 거부할 수도 있습니다. <br>
															다만 쿠키 설치를 거부할 경우 웹 사용이 불편해지며 로그인이 필요한 일부 서비스 이용에 어려움이 있을 수 있습니다. <br>
															설정 방법의 예 <br>
															1) Internet Explorer의 경우 : <br>
															웹 브라우저 상단의 도구 메뉴 > 인터넷 옵션 > 개인정보 > 설정 <br>
															2) Chrome의 경우 : <br>
															웹 브라우저 우측의 설정 메뉴 > 화면 하단의 고급 설정 표시 > 개인정보의 콘텐츠 설정 버튼 > 쿠키
														</p>
													</div>
													<div class="term_txtbox">
														<p class="title">9. 개인정보의 안전성 확보 조치</p>
														<p class="desc">
															회사는 고객의 개인정보를 보호하고 개인정보와 관련한 불만을 처리하기 위하여 아래와 같이 관련 부서 및 개인정보관리책임자를 지정하고 있습니다. 
															<br><br>
															개인정보관리책임자 성명 : 강서구 <br>
															전화번호 : 010-5412-8200 <br>
															이메일 : koreaballoon@gmail.com
															<br><br>
															귀하께서는 회사의 서비스를 이용하시며 발생하는 모든 개인정보보호 관련 민원을 개인정보관리책임자 혹은 담당부서로 신고하실 수 있습니다. 회사는 이용자들의 신고사항에 대해 신속하게 충분한 답변을 드릴 것입니다. <br>
															기타 개인정보침해에 대한 신고나 상담이 필요하신 경우에는 아래 기관에 문의하시기 바랍니다. <br>
															.개인분쟁조정위원회 (www.1336.or.kr/1336) <br>
															.정보보호마크인증위원회 (www.eprivacy.or.kr/02-580-0533~4) <br>
															.대검찰청 인터넷범죄수사센터 (http://icic.sppo.go.kr/02-3480-3600) <br>
															.경찰청 사이버테러대응센터 (www.ctrc.go.kr/02-392-0330) 
														</p>
													</div>
												</div>
											</li>
										</ul>
									</li>
								</ul>
								<div class="termitem">
									<div class="all_chekbox check_box">
										<p class="txt">
											위의 개인정보 수집 및 이용에 동의하십니까?
										</p>
										<div class="check_box">
											<input type="checkbox" name="terms" id="allTerms" class="input_check">
											<label for="allTerms" class="label_check">동의함</label>
										</div>								
									</div>
								</div>
							</div>

							<!-- Kcaptcha -->
							<div class="captcha_box">
								<!-- pc -->
								<div class="pc">
									<fieldset id="captcha" class="kcaptcha">
										<legend><label for="captcha_key">자동등록방지</label></legend>
										<img src="<?php echo $path ?>img/kcaptcha_img.png" alt="" class="captcha_img">
										<input type="text" name="captcha_key" id="captcha_key" required="" class="captcha_key captcha_box required" size="6" maxlength="6" placeholder="숫자 6자리">
										<button type="button" id="captcha_mp3" class="captcha_mp3"><span></span>숫자음성듣기</button>
										<button type="button" id="captcha_reload" class="captcha_reload"><span></span>새로고침</button>
										<span id="captcha_info" class="captcha_info">자동등록방지 숫자를 순서대로 입력하세요.</span>
									</fieldset>
								</div>
								<!-- mobile -->
								<div class="tablet">
									<fieldset id="captcha" class="kcaptcha m_captcha">
										<legend><label for="captcha_key">자동등록방지</label></legend>
										<audio id="captcha_audio" class="captcha_audio" controls="" src="https://marronde.com/project/data/cache/kcaptcha-b2406b22399ab187020d5f6a732c1f5f_1797521122.mp3?t=1797521122343"></audio>
										<img src="<?php echo $path ?>img/kcaptcha_img.png" alt="" class="captcha_img">
										<input type="text" name="captcha_key" id="captcha_key" required="" class="captcha_key captcha_box required" size="6" maxlength="6" placeholder="숫자 6자리">
										<button type="button" id="captcha_reload" class="captcha_reload"><span></span>새로고침</button>
										<span id="captcha_info" class="captcha_info">자동등록방지 숫자를 순서대로 입력하세요.</span>
									</fieldset>
								</div>
								<div class="btnbox">
									<button type="button" class="button typeA">제출하기</button>
								</div>
							</div>

							<!-- reCAPTCHA -->	
							<div class="captcha_box">
								<img src="<?php echo $path ?>img/reCAPTCHA_img.png" alt="" class="reCAPTCHA_img">
								<div class="btnbox">
									<button type="button" class="button typeA">제출하기</button>
								</div>
							</div>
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
		$(".header .h_nav > li").eq(4).addClass("active")
	</script>


</body>

</html>