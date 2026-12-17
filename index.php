<?php include_once __DIR__."/config.inc.php"; ?>
<?php
$ogImage = (empty($_SERVER['HTTPS']) ? 'http' : 'https')."://".$_SERVER["HTTP_HOST"].$_SERVER["REQUEST_URI"]."assets/img/pedreira-bastos-share.png";
$whatsappLink = "https://wa.me/".WHATSAPP_FULL;
$products = [
	["name" => "Brita Graduada Simples", "img" => "brita-graduada-simples.png"],
	["name" => "Pedra Marroada", "img" => "pedra-marroada.webp"],
	["name" => "Gravilhão 3/4", "img" => "gravilhao-3-4.webp"],
	["name" => "Gravilhão 5/8", "img" => "gravilhao-5-8.jpg"],
	["name" => "Gravilhão", "img" => "gravilhao.png"],
	["name" => "Pó de Pedra", "img" => "po-de-pedra.jpg"],
	["name" => "Matacão", "img" => "matacao.jpg"],
];
$highlights = [
	["Matérias-primas de excelência", "Qualidade superior e padronizada em todos os nossos produtos."],
	["Logística eficiente", "Independentemente da quantidade ou da localização, estamos prontos para atender."],
	["Atendimento personalizado", "Valorizamos cada cliente e entendemos as necessidades de cada obra."],
	["Controle de qualidade rigoroso", "Padrões rigorosos de controle em todas as etapas do processo."],
	["Inovação constante", "Investimento em tecnologias modernas e práticas avançadas."],
	["Sustentabilidade ambiental", "Extração planejada para preservar a biodiversidade local."],
];
$steps = [
	["Britagem primária", "O britador de mandíbula recebe a pedra bruta da frente de lavra e um braço rompedor fragmenta os blocos grandes demais."],
	["Britagem secundária", "A peneira de escalpe separa os finos e um britador cônico rebrita o restante até tamanhos intermediários."],
	["Britagem terciária", "Um segundo britador cônico faz a britagem fina e envia o material direto às peneiras, que o classificam por granulometria."],
	["Produto pronto", "Já separados, brita, gravilhão e pó de pedra seguem para as pilhas de estoque e a expedição."],
];
// Ícones em linha (mesmo traço em todo o site)
$icon = [
	"check" => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>',
	"arrow" => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>',
	"phone" => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4h3.5l1.5 4-2 1.5a11 11 0 0 0 6.5 6.5l1.5-2 4 1.5V19a1 1 0 0 1-1 1A16 16 0 0 1 4 5a1 1 0 0 1 1-1z"/></svg>',
	"whatsapp" => '<svg class="icon-fill" viewBox="0 0 24 24" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/></svg>',
	"mail" => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3.5 6.5L12 13l8.5-6.5"/></svg>',
	"instagram" => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17" cy="7" r="0.6"/></svg>',
	"pin" => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s7-6.2 7-12a7 7 0 0 0-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="9" r="2.5"/></svg>',
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<title><?=TITLE?></title>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="<?=DESCRIPTION?>">
<meta property="og:title" content="<?=TITLE?>">
<meta property="og:description" content="<?=DESCRIPTION?>">
<meta property="og:image" content="<?=$ogImage?>">
<link type="image/png" rel="icon" href="./assets/img/favicon.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap">
<link type="text/css" rel="stylesheet" href="./assets/css/style.css?v=<?=VERSION?>">
<script type="importmap">{"imports": {"three": "https://cdn.jsdelivr.net/npm/three@0.160.0/build/three.module.min.js", "three/addons/": "https://cdn.jsdelivr.net/npm/three@0.160.0/examples/jsm/"}}</script>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>
<body>
<div class="loading"></div>

<header class="header" id="header">
	<div class="container header-inner">
		<a href="#home" class="brand"><img src="./assets/img/pedreira-bastos-logo-color.png" alt="<?=NAME?>"></a>
		<nav class="nav" id="nav">
			<a href="#producao">Produção</a>
			<a href="#sobre">Sobre</a>
			<a href="#produtos">Produtos</a>
			<a href="#atendimento">Atendimento</a>
		</nav>
		<a href="tel:<?=PHONE_FULL?>" class="btn btn-primary header-cta"><?=$icon["phone"]?><?=PHONE?></a>
		<button class="menu-toggle" id="menuToggle" aria-label="Abrir menu" aria-expanded="false" aria-controls="nav">
			<span></span><span></span><span></span>
		</button>
	</div>
</header>

<main>
<section class="hero" id="home">
	<svg class="hero-waves" viewBox="0 0 1440 760" preserveAspectRatio="none" aria-hidden="true">
		<defs>
			<linearGradient id="waveDark" x1="0" y1="0" x2="1" y2="1">
				<stop offset="0" stop-color="#2a3f48"/>
				<stop offset="1" stop-color="#162026"/>
			</linearGradient>
			<linearGradient id="waveStone" x1="0" y1="0" x2="0" y2="1">
				<stop offset="0" stop-color="#e9edee"/>
				<stop offset="1" stop-color="#dde3e4"/>
			</linearGradient>
		</defs>
		<g class="wave-top">
			<path d="M760 0 C900 170 1070 300 1440 290 L1440 0 Z" fill="url(#waveStone)"/>
			<path d="M980 0 C1080 105 1220 180 1440 172 L1440 0 Z" fill="url(#waveDark)"/>
			<path d="M700 0 C870 205 1065 345 1440 336" class="wave-line"/>
		</g>
		<g class="wave-bottom">
			<path d="M0 610 C300 580 560 670 800 730 C880 750 940 760 1000 760 L0 760 Z" fill="url(#waveStone)"/>
			<path d="M0 680 C220 668 400 720 540 760 L0 760 Z" fill="#d6dcde"/>
			<path d="M0 575 C320 540 580 640 840 718 C910 740 960 755 1010 760" class="wave-line"/>
		</g>
	</svg>
	<div class="container hero-grid">
		<div class="hero-content">
			<span class="label">Pedreira em Feira de Santana · BA</span>
			<h1>Construindo sonhos, <br><span class="accent">pedra por pedra.</span></h1>
			<p>Especialistas na extração de pedras para construção civil, com um serviço honesto e confiável do orçamento à entrega.</p>
			<div class="actions">
				<a href="#atendimento" class="btn btn-primary">Solicitar orçamento <?=$icon["arrow"]?></a>
				<a href="#produtos" class="btn btn-outline">Ver produtos</a>
			</div>
		</div>
		<div class="hero-mosaic" aria-hidden="true">
			<figure class="tile tile-main"><img src="./assets/products/brita-graduada-simples.png" alt=""><figcaption>Brita Graduada</figcaption></figure>
			<figure class="tile"><img src="./assets/products/matacao.jpg" alt=""><figcaption>Matacão</figcaption></figure>
			<figure class="tile"><img src="./assets/products/pedra-marroada.webp" alt=""><figcaption>Pedra Marroada</figcaption></figure>
		</div>
	</div>
</section>

<section class="section section-dark production" id="producao">
	<div class="container">
		<div class="section-head reveal">
			<span class="label">Produção</span>
			<h2>Do bloco bruto à brita pronta</h2>
			<p>Todo o material passa por três estágios de britagem, com pulmões de brita entre eles, e é classificado nas peneiras antes de chegar à sua obra.</p>
		</div>

		<div class="flow reveal" id="flow">
			<div class="plant3d" id="plant3d">
				<div class="plant3d-scroll">
					<div class="plant3d-stage">
						<?php foreach($steps as $i => $st): ?>
						<div class="plant3d-badge" data-step="<?=$i?>"><span><?=sprintf("%02d", $i + 1)?></span></div>
						<?php endforeach; ?>
						<div class="plant3d-caption">
							<button type="button" class="plant3d-nav" data-dir="-1" aria-label="Etapa anterior"><?=$icon["arrow"]?></button>
							<div class="plant3d-caption-text"><span></span><strong></strong></div>
							<button type="button" class="plant3d-nav" data-dir="1" aria-label="Próxima etapa"><?=$icon["arrow"]?></button>
						</div>
					</div>
					<div class="plant-fallback"><?php readfile(__DIR__."/partials/plant.svg"); ?></div>
				</div>
			</div>

			<ol class="flow-steps">
				<?php foreach($steps as $i => $st): ?>
				<li class="flow-step" data-step="<?=$i?>">
					<span class="flow-step-num"><?=sprintf("%02d", $i + 1)?></span>
					<h3><?=$st[0]?></h3>
					<p><?=$st[1]?></p>
				</li>
				<?php endforeach; ?>
			</ol>
		</div>
	</div>
</section>

<section class="section section-alt" id="sobre">
	<div class="container">
		<div class="section-head reveal">
			<span class="label">Sobre a empresa</span>
			<h2>Brita e pedras para construção, direto da pedreira</h2>
			<p>Extraímos e beneficiamos pedras em Feira de Santana para obras de todos os portes, com material padronizado e entrega na região.</p>
		</div>
		<div class="grid grid-3">
			<article class="card reveal">
				<span class="card-num">01</span>
				<h3>Missão</h3>
				<p>Construir o futuro com solidez e comprometimento, fornecendo materiais de qualidade que impulsionam o progresso e inspiram confiança.</p>
			</article>
			<article class="card reveal">
				<span class="card-num">02</span>
				<h3>Visão</h3>
				<p>Ser referência na indústria de pedreiras, reconhecida pela excelência, inovação e responsabilidade ambiental.</p>
			</article>
			<article class="card reveal">
				<span class="card-num">03</span>
				<h3>Valores</h3>
				<ul class="checklist">
					<li><?=$icon["check"]?>Sustentabilidade</li>
					<li><?=$icon["check"]?>Inovação contínua</li>
					<li><?=$icon["check"]?>Prestatividade</li>
					<li><?=$icon["check"]?>Confiabilidade</li>
					<li><?=$icon["check"]?>Honestidade</li>
					<li><?=$icon["check"]?>Valorização das pessoas</li>
				</ul>
			</article>
		</div>
	</div>
</section>

<section class="section" id="diferenciais">
	<div class="container">
		<div class="section-head reveal">
			<span class="label">Nossos diferenciais</span>
			<h2>Por que comprar da Pedreira Bastos</h2>
		</div>
		<div class="grid grid-3">
			<?php foreach($highlights as $h): ?>
			<div class="feature reveal">
				<span class="feature-icon"><?=$icon["check"]?></span>
				<div>
					<h3><?=$h[0]?></h3>
					<p><?=$h[1]?></p>
				</div>
			</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="section section-alt" id="produtos">
	<div class="container">
		<div class="section-head reveal">
			<span class="label">Produtos</span>
			<h2>Conheça nossos produtos</h2>
			<p>Clique em um produto para pedir o orçamento direto pelo WhatsApp.</p>
		</div>
		<div class="grid grid-4">
			<?php foreach($products as $p): ?>
			<a class="product reveal" href="<?=$whatsappLink?>?text=<?=rawurlencode("Olá! Gostaria de um orçamento de ".$p["name"].".")?>" target="_blank" rel="noopener">
				<div class="product-img"><img src="./assets/products/<?=$p["img"]?>" alt="<?=$p["name"]?>" loading="lazy"></div>
				<div class="product-body">
					<h3><?=$p["name"]?></h3>
					<span class="product-link">Pedir orçamento <?=$icon["arrow"]?></span>
				</div>
			</a>
			<?php endforeach; ?>
			<div class="product product-help reveal">
				<h3>Não sabe qual material usar?</h3>
				<p>Nossa equipe indica o produto certo para o seu projeto.</p>
				<a href="<?=$whatsappLink?>" target="_blank" rel="noopener" class="btn btn-light">Falar com a equipe</a>
			</div>
		</div>
	</div>
</section>

<section class="cta-band">
	<div class="container">
		<div class="cta-box reveal">
			<svg class="cta-lines" viewBox="0 0 600 300" preserveAspectRatio="none" aria-hidden="true">
				<path d="M0 230 C160 190 300 260 420 300"/>
				<path d="M260 0 C340 110 460 170 600 160"/>
			</svg>
			<div class="cta-text">
				<h2>Precisa de material para a sua obra?</h2>
				<p>Fale com a nossa equipe e receba seu orçamento sem compromisso.</p>
			</div>
			<div class="cta-actions">
				<a href="<?=$whatsappLink?>" target="_blank" rel="noopener" class="btn btn-light"><?=$icon["whatsapp"]?>Chamar no WhatsApp</a>
				<a href="tel:<?=PHONE_FULL?>" class="btn btn-outline-light"><?=$icon["phone"]?><?=PHONE?></a>
			</div>
		</div>
	</div>
</section>

<section class="section" id="atendimento">
	<div class="container contact">
		<div>
			<div class="section-head reveal">
				<span class="label">Atendimento</span>
				<h2>Fale com a gente</h2>
				<p>Nossa equipe está pronta para orientar e garantir que você faça a escolha certa para o seu projeto.</p>
			</div>
			<ul class="contact-list">
				<li><span class="contact-icon"><?=$icon["whatsapp"]?></span><div><small>WhatsApp</small><a href="<?=$whatsappLink?>" target="_blank" rel="noopener"><?=WHATSAPP?></a></div></li>
				<li><span class="contact-icon"><?=$icon["phone"]?></span><div><small>Telefone</small><a href="tel:<?=PHONE_FULL?>"><?=PHONE?></a></div></li>
				<li><span class="contact-icon"><?=$icon["mail"]?></span><div><small>E-mail</small><a href="mailto:<?=EMAIL?>"><?=EMAIL?></a></div></li>
				<li><span class="contact-icon"><?=$icon["instagram"]?></span><div><small>Instagram</small><a href="https://instagram.com/<?=INSTAGRAM?>" target="_blank" rel="noopener">@<?=INSTAGRAM?></a></div></li>
				<li><span class="contact-icon"><?=$icon["pin"]?></span><div><small>Endereço</small><a href="https://maps.google.com?q=<?=urlencode(ADDRESS)?>" target="_blank" rel="noopener"><?=ADDRESS?></a></div></li>
			</ul>
		</div>
		<form class="card form reveal">
			<h3>Solicite um orçamento</h3>
			<div class="field">
				<label for="name">Seu nome</label>
				<input type="text" name="name" id="name" autocomplete="name">
				<div class="helper error" id="nameHelper"></div>
			</div>
			<div class="field">
				<label for="phone">Telefone</label>
				<input type="tel" name="phone" id="phone" autocomplete="tel">
				<div class="helper error" id="phoneHelper"></div>
			</div>
			<div class="field">
				<label for="message">Mensagem</label>
				<textarea id="message" name="message" rows="4" placeholder="Material, quantidade e local de entrega"></textarea>
				<div class="helper error" id="messageHelper"></div>
			</div>
			<div class="helper error" id="captchaHelper"></div>
			<div class="helper success" id="buttonHelper"></div>
			<button type="submit" class="btn btn-primary g-recaptcha" data-sitekey="<?=CAPTCHA_SITE_KEY?>" data-callback="onSubmit" data-action="submit">Enviar mensagem</button>
			<p class="recaptcha-note">Protegido por reCAPTCHA. Aplicam-se a <a href="https://policies.google.com/privacy" target="_blank" rel="noopener">Política de Privacidade</a> e os <a href="https://policies.google.com/terms" target="_blank" rel="noopener">Termos de Serviço</a> do Google.</p>
		</form>
	</div>
</section>
</main>

<footer class="footer">
	<div class="container">
		<div class="footer-top">
			<div class="footer-brand">
				<a href="#home"><img src="./assets/img/pedreira-bastos-logo-white.png" alt="<?=NAME?>"></a>
				<p>Especialistas na extração de pedras, oferecendo um serviço honesto e confiável.</p>
			</div>
			<div class="footer-col">
				<h4>Navegação</h4>
				<a href="#producao">Produção</a>
				<a href="#sobre">Sobre</a>
				<a href="#diferenciais">Diferenciais</a>
				<a href="#produtos">Produtos</a>
				<a href="#atendimento">Atendimento</a>
			</div>
			<div class="footer-col">
				<h4>Contato</h4>
				<a href="tel:<?=PHONE_FULL?>"><?=PHONE?></a>
				<a href="<?=$whatsappLink?>" target="_blank" rel="noopener">WhatsApp <?=WHATSAPP?></a>
				<a href="mailto:<?=EMAIL?>"><?=EMAIL?></a>
			</div>
		</div>
		<div class="footer-bottom">
			<span>© <?=date("Y")?> Pedreira Bastos · CNPJ <?=CNPJ?></span>
			<span>Desenvolvido por <a href="https://leandroboari.com" target="_blank" rel="noopener">Leandro Boari</a></span>
		</div>
	</div>
</footer>

<a href="<?=$whatsappLink?>" target="_blank" rel="noopener" class="whatsapp-float" aria-label="Fale conosco pelo WhatsApp"><?=$icon["whatsapp"]?></a>

<script>
// Header: sombra ao rolar + menu mobile
const header = document.getElementById("header");
const toggle = document.getElementById("menuToggle");
const onScroll = () => header.classList.toggle("scrolled", window.scrollY > 8);
window.addEventListener("scroll", onScroll, { passive: true });
onScroll();
toggle.addEventListener("click", () => {
	const open = header.classList.toggle("open");
	toggle.setAttribute("aria-expanded", open);
});
document.querySelectorAll("#nav a, .brand").forEach(a => a.addEventListener("click", () => {
	header.classList.remove("open");
	toggle.setAttribute("aria-expanded", "false");
}));

// Animação ao rolar
if ("IntersectionObserver" in window && !matchMedia("(prefers-reduced-motion: reduce)").matches) {
	document.documentElement.classList.add("js-reveal");
	const io = new IntersectionObserver(entries => entries.forEach(e => {
		if (!e.isIntersecting) return;
		const siblings = [...e.target.parentElement.children].filter(el => el.classList.contains("reveal"));
		e.target.style.transitionDelay = Math.max(0, siblings.indexOf(e.target)) % 4 * 80 + "ms";
		e.target.classList.add("in");
		io.unobserve(e.target);
	}), { threshold: 0.15, rootMargin: "0px 0px -40px 0px" });
	document.querySelectorAll(".reveal").forEach(el => io.observe(el));
}

// Produção: acende uma etapa por vez
(() => {
	const flow = document.getElementById("flow");
	const items = [...flow.querySelectorAll("[data-step]")];
	const N = flow.querySelectorAll(".flow-step").length;
	let step = 0, timer = null;
	const show = () => {
		items.forEach(el => el.classList.toggle("active", +el.dataset.step === step));
		flow.dispatchEvent(new CustomEvent("stepchange", { detail: step }));
		step = (step + 1) % N;
	};
	const interval = innerWidth < 860 ? 3400 : 2200;   // no celular a câmera precisa de tempo para chegar
	let resume = null;
	const start = () => { if (!timer) { show(); timer = setInterval(show, interval); } };
	const stop = () => { clearInterval(timer); timer = null; };
	// ir para uma etapa (setas da legenda ou toque nos cards) e retomar depois de um tempo
	const go = n => { stop(); clearTimeout(resume); step = (n + N) % N; show(); resume = setTimeout(start, 7000); };
	flow.addEventListener("stepgo", e => go(e.detail));
	flow.querySelectorAll(".flow-step").forEach(el => el.addEventListener("click", () => go(+el.dataset.step)));
	if ("IntersectionObserver" in window) {
		new IntersectionObserver(([e]) => e.isIntersecting ? start() : stop(), { threshold: 0.3 }).observe(flow);
	} else start();
	items.forEach(el => el.addEventListener("mouseenter", () => { stop(); step = +el.dataset.step; show(); }));
	flow.addEventListener("mouseleave", () => { if (!resume) start(); });
})();

// Loading
const loading = document.querySelector(".loading");
function setLoading(active) {
	loading.classList.toggle("active", active);
}

// Formulário de contato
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
					input.classList.add("active");
				});
			}
			if(response.success) {
				var input = document.querySelector("#buttonHelper");
				input.innerText = response.success;
				input.classList.add("active");
				form.reset();
			}
		}
		setTimeout(() => setLoading(false), 300);
	};
	request.send(formData);
}
</script>
<script type="module">
// Planta 3D: só baixa o Three.js quando a seção "Produção" está perto da tela
const plant = document.getElementById("plant3d");
const plantIO = new IntersectionObserver(async ([e]) => {
	if (!e.isIntersecting) return;
	plantIO.disconnect();
	try {
		const { mountPlant } = await import("./assets/js/plant3d.js?v=<?=VERSION?>");
		mountPlant(plant);
	} catch (err) {
		console.warn("Planta 3D indisponível, mantendo a ilustração.", err);
	}
}, { rootMargin: "600px 0px" });
plantIO.observe(plant);
</script>
</body>
</html>
