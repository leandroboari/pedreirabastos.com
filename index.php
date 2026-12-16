<?php include_once __DIR__."/config.inc.php"; ?>
<!DOCTYPE html>
<html>
<head>
<title><?=TITLE?></title>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="<?=DESCRIPTION?>">
<?php
$ogImage = (empty($_SERVER['HTTPS']) ? 'http' : 'https')."://".$_SERVER["HTTP_HOST"].$_SERVER["REQUEST_URI"]."assets/img/pedreira-bastos-share.png";
?>
<meta property="og:image" content="<?=$ogImage?>">
<link type="image/png" rel="icon" href="./assets/img/favicon.png">
<link type="text/css" rel="stylesheet" href="./assets/css/style.css?v=<?=VERSION?>">
<link type="text/css" rel="preconnect" href="https://fonts.googleapis.com">
<link type="text/css" rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link type="text/css" rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap">
<script src="https://www.google.com/recaptcha/api.js"></script>
</head>
<body>
<div class="loading"></div>
<div id="home"></div>
<div class="header">
	<div class="container">
		<a href="#home"><img src="./assets/img/pedreira-bastos-logo-color.png" class="logo" alt="<?=NAME?> Logo"></a>
		<div class="mobile-menu-button">
			<div class="hamburger-icon">
				<span></span>
				<span></span>
				<span></span>
			</div>
			<span class="text">Menu</span>
		</div>
		<div class="nav">
			<a href="#about">Sobre Nós</a>
			<div class="dot"></div>
			<a href="#products">Produtos</a>
			<div class="dot"></div>
			<a href="#customer-service">Atendimento</a>
		</div>
		<a href="tel:<?=PHONE_FULL?>" class="phone">
			<div class="circle">
				<img src="./assets/img/phone.svg">
			</div>
			<div>
				<div class="row">Entre em contato</div>
				<div class="row"><b><?=PHONE?></b></div>
			</div>
		</a>
	</div>
</div>
<div class="banner">
	<div class="container">
		<div class="title">
			<div class="row-1">
				<div class="line"></div>
				<h1>Construindo sonhos, pedra por pedra.</h1>
			</div>
			<h2>Especialistas na extração de pedras, oferecendo um serviço honesto e confiável.</h2>
			<a href="#about" class="button black">Saiba mais</a>
		</div>
		<img src="./assets/img/header-excavator.png" class="excavator">
		<div class="excavator-square"><img src="./assets/img/header-excavator-arrows.png"></div>
	</div>
</div>
<div class="section about" id="about">
	<div class="container">
		<div class="section-title">
			<img src="./assets/img/pedreira-bastos-about-icon.png" class="icon">
			<h1>Sobre a Empresa</h1>
		</div>
		<div class="columns">
			<div class="column column-1">
				<img src="./assets/img/about-mission.png">
				<h1>Missão</h1>
				<p>Construir o futuro com solidez e comprometimento, fornecendo materiais de qualidade incomparável que impulsionam o progresso e inspiram confiança. Nossa missão é ser a pedra fundamental dos projetos de nossos clientes, contribuindo para o desenvolvimento sustentável e a construção de um legado duradouro.</p>
			</div>
			<div class="column column-2">
				<img src="./assets/img/about-vision.png">
				<h1>Visão</h1>
				<p>Ser a referência na indústria de pedreiras, reconhecida por nossa excelência em fornecer materiais de construção inigualáveis. Buscamos incessantemente inovação, eficiência e responsabilidade ambiental, visando liderar o setor com integridade e compromisso com o desenvolvimento social e econômico.</p>
			</div>
			<div class="column column-3">
				<img src="./assets/img/about-values.png">
				<h1>Valores</h1>
				<ul>
					<li>Sustentabilidade</li>
					<li>Inovação Contínua</li>
					<li>Prestatividade</li>
					<li>Confiabilidade</li>
					<li>Honestidade</li>
					<li>Valorização das pessoas</li>
				</ul>
			</div>
		</div>
	</div>
</div>
<div class="section highlights">
	<div class="container">
		<div class="left">
			<div class="section-title">
				<img src="./assets/img/highlights-rocket.png" class="icon">
				<h1>Nossos Diferenciais</h1>
				<h2>O custo-benefício que proporcionamos é a certeza de que você está fazendo a escolha certa para o sucesso da sua construção.</h2>
				<a href="#customer-service" class="button black">Entrar em contato</a>
			</div>
		</div>
		<div class="right">
			<div class="item">
				<img src="./assets/img/highlights-check.svg" class="icon" />
				<div class="text">
					<h3>Matérias-Primas de Excelência</h3>
					<p>Qualidade superior em todos os nossos produtos.</p>
				</div>
			</div>
			<div class="item">
				<img src="./assets/img/highlights-check.svg" class="icon" />
				<div class="text">
					<h3>Logística Eficiente</h3>
					<p>Independentemente da quantidade ou localização, estamos prontos para atender.</p>
				</div>
			</div>
			<div class="item">
				<img src="./assets/img/highlights-check.svg" class="icon" />
				<div class="text">
					<h3>Atendimento Personalizado</h3>
					<p>Valorizamos cada cliente e buscamos entender suas necessidades específicas.</p>
				</div>
			</div>
			<div class="item">
				<img src="./assets/img/highlights-check.svg" class="icon" />
				<div class="text">
					<h3>Controle de Qualidade Rigoroso</h3>
					<p>Implementamos rigorosos padrões de controle de qualidade em todas as etapas do processo.</p>
				</div>
			</div>
			<div class="item">
				<img src="./assets/img/highlights-check.svg" class="icon" />
				<div class="text">
					<h3>Inovação Constante</h3>
					<p>Investindo em tecnologias modernas e práticas avançadas</p>
				</div>
			</div>
			<div class="item">
				<img src="./assets/img/highlights-check.svg" class="icon" />
				<div class="text">
					<h3>Sustentabilidade Ambiental</h3>
					<p>Nosso processo de extração é cuidadosamente planejado para preservar a biodiversidade local.</p>
				</div>
			</div>
		</div>
	</div>
</div>
<div class="section products" id="products">
	<div class="container">
		<div class="section-title">
			<img src="./assets/img/products-icon.png" class="icon">
			<h1>Conheça os Produtos</h1>
			<h2>Venha conhecer a qualidade incomparável da Pedreira Bastos.</h2>
			<a href="#customer-service" class="button black">Entrar em contato</a>
		</div>

		<div class="columns">
			<div class="column column-1">
				<div class="item pp" style="background-image: url(./assets/products/brita-graduada-simples.png)">
					<div class="name">Brita Graduada Simples</div>
				</div>
				<div class="item p" style="background-image: url(./assets/products/matacao.jpg)">
					<div class="name">Matacão</div>
				</div>
				<div class="item p" style="background-image: url(./assets/products/gravilhao.png)">
					<div class="name">Gravilhão</div>
				</div>
			</div>
			<div class="column column-2">
				<div class="item m" style="background-image: url(./assets/products/pedra-marroada.webp)">
					<div class="name">Pedra Marroada</div>
				</div>
				<div class="item gg" style="background-image: url(./assets/products/gravilhao-3-4.webp)">
					<div class="name">Gravilhão 3/4</div>
				</div>
			</div>
			<div class="column column-3">
				<div class="item g" style="background-image: url(./assets/products/po-de-pedra.jpg)">
					<div class="name">Pó de pedra</div>
				</div>
				<div class="item m" style="background-image: url(./assets/products/gravilhao-5-8.jpg)">
					<div class="name">Gravilhão 5/8</div>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="customer-service" id="customer-service">
	<div class="container">
		<div class="section-title">
			<img src="./assets/img/customer-service-icon.png" class="icon">
			<h1>Atendimento ao Cliente</h1>
			<h2>Nossa equipe está sempre pronta para fornecer orientações e garantir que você faça a escolha certa para o seu projeto.</h2>
		</div>

		<div class="sides">
			<div class="infos">
				<div class="info">
					<img src="./assets/img/whatsapp.png" class="icon"> <a href="https://wa.me/<?=WHATSAPP_FULL?>" target="_blank"><?=WHATSAPP?></a>
				</div>
				<div class="info">
					<img src="./assets/img/instagram.png" class="icon"> <a href="https://instagram.com/<?=INSTAGRAM?>" target="_blank">instagram.com/<?=INSTAGRAM?></a>
				</div>
				<div class="info">
					<img src="./assets/img/telephone.png" class="icon"> <a href="tel:<?=PHONE_FULL?>" target="_blank"><?=PHONE?>4</a>
				</div>
				<div class="info">
					<img src="./assets/img/envelope.png" class="icon"> <a href="mailto:<?=EMAIL?>" target="_blank"><?=EMAIL?></a>
				</div>
				<div class="info">
					<img src="./assets/img/geo-alt.png" class="icon"> <a href="https://maps.google.com?q=<?=ADDRESS?>" target="_blank"><?=ADDRESS?></a>
				</div>
				<div class="business-picture" style="background-image: url(./assets/img/business-picture.png)"></div>
			</div>
			<form class="form">
				<h1>Entre em contato</h1>
				<div class="row">
					<label for="name">Seu nome</label>
					<input type="text" name="name" id="name">
					<div class="helper error" id="nameHelper"></div>
				</div>
				<div class="row">
					<label for="phone">Telefone</label>
					<input type="text" name="phone" id="phone">
					<div class="helper error" id="phoneHelper"></div>
				</div>
				<div class="row">
					<label for="message">Mensagem</label>
					<textarea id="message" name="message"></textarea>
					<div class="helper error" id="messageHelper"></div>
				</div>
				<div class="helper error" id="captchaHelper"></div>
				<div class="helper success" id="buttonHelper"></div>
				<button type="submit" class="button green g-recaptcha" data-sitekey="<?=CAPTCHA_SITE_KEY?>" data-callback="onSubmit" data-action="submit">Enviar</button>
			</form>
		</diV>
	</div>
</div>

<div class="footer">
	<div class="container">
		<div class="footer-1">
			<a href="#home"><img src="./assets/img/pedreira-bastos-logo-white.png" class="logo"></a>
			<div class="copyrights">
				<div>Pedreira Bastos © <script>document.write(new Date().getFullYear())</script></div>
				<div>Todos os direitos reservados.</div>
				<div>CNPJ: <?=CNPJ?></div>
				<div class="powered-by">Desenvolvido por <a href="https://leandroboari.com" target="_blank">Leandro Boari</a>.</div>
			</div>
		</div>
		<div class="text-about">
			Especialistas na extração de pedras, oferecendo um serviço honesto e confiável.
		</div>
		<div class="links">
			<h1>Navegação</h1>
			<ul>
				<li><a href="#home">Início</a></li>
				<li><a href="#about">Sobre</a></li>
				<li><a href="#products">Produtos</a></li>
				<li><a href="#customer-service">Atendimento</a></li>
			</ul>	
		</div>
	</div>
</div>

<script>
// Mobile Menu
const navbar = document.querySelector(".header")
document.querySelector(".mobile-menu-button").addEventListener("click", (event) => {
	if(navbar.classList.contains("open-menu")) navbar.classList.remove("open-menu")
	else navbar.classList.add("open-menu")
})
document.querySelectorAll(".nav a, .header .logo").forEach(item => {
	item.addEventListener("click", () => {
		navbar.classList.remove("open-menu")
	})
})

// Loading
const loading = document.querySelector(".loading");
function setLoading(active) {
	if(active) loading.classList.add("active");
	else loading.classList.remove("active");
}

// Contact form
const form = document.querySelector("form");
function onSubmit() {
	setLoading(true);
	document.querySelectorAll(".helper").forEach(item => {
		item.classList.remove("active");
		item.innerText = "";
	});
	var formData = new FormData(form);
	var request = new XMLHttpRequest();
	request.open("POST", "contact.php", true);
	request.onload = () => {
		if (request.status >= 200 && request.status < 300) {
			var response = JSON.parse(request.responseText);
			if(response.errors) {
				response.errors.forEach(item => {
					var input = document.querySelector("#"+item.input+"Helper");
					input.innerText = item.message;
					input.classList.add("active")
				});
			}
			if(response.success) {
				var input = document.querySelector("#buttonHelper");
				input.innerText = response.success;
				input.classList.add("active");
			}
		}
		setTimeout(() => {
			setLoading(false);
		}, 300);
	};
	request.send(formData);
};
</script>

</body>
</html>