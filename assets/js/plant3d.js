/*
 * Pedreira Bastos — planta de britagem em 3D (Three.js)
 * Mandíbula -> peneira de escalpe + cone secundário -> cone terciário -> peneira -> pilhas.
 * Carregado sob demanda por index.php quando a seção "Produção" se aproxima da tela.
 */
import * as THREE from "three";
import { RoomEnvironment } from "three/addons/environments/RoomEnvironment.js";

const TEAL = 0x1fa797;
const UP = new THREE.Vector3(0, 1, 0);

// Estações: centro no chão, raio do destaque e ponto onde fica o número
// Posições (eixo x) de cada equipamento e dos pulmões de brita entre as etapas
const X = { jaw: -14.2, surge1: -10.6, scalper: -6.9, cone1: -4.1, surge2: -0.9, cone2: 2.8, screen: 8.0, piles: 11.8 };

const STATIONS = [
	{ x: X.jaw - 0.8, z: 0, r: 2.8, anchor: [X.jaw - 0.3, 5.2, 0] },
	{ x: (X.scalper + X.cone1) / 2, z: 0, r: 3.0, anchor: [(X.scalper + X.cone1) / 2, 3.6, 0] },
	{ x: (X.cone2 + X.screen) / 2, z: 0, r: 3.6, anchor: [(X.cone2 + X.screen) / 2, 3.9, 0] },
	{ x: X.piles, z: 0, r: 2.7, anchor: [X.piles, 2.6, 0] },
];

export function mountPlant(root) {
	const stage = root.querySelector(".plant3d-stage");
	const badges = [...root.querySelectorAll(".plant3d-badge")];
	const flow = document.getElementById("flow");
	const reduce = matchMedia("(prefers-reduced-motion: reduce)").matches;
	const small = innerWidth < 860;

	let renderer;
	try {
		renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
	} catch (e) {
		return false;
	}
	renderer.setPixelRatio(Math.min(devicePixelRatio, small ? 1.5 : 2));
	renderer.setClearColor(0x000000, 0);
	renderer.outputColorSpace = THREE.SRGBColorSpace;
	renderer.toneMapping = THREE.ACESFilmicToneMapping;
	renderer.toneMappingExposure = 1.15;
	renderer.shadowMap.enabled = true;
	renderer.shadowMap.type = THREE.PCFSoftShadowMap;
	stage.prepend(renderer.domElement);

	const scene = new THREE.Scene();
	scene.fog = new THREE.Fog(0x162026, 36, 58);
	const pmrem = new THREE.PMREMGenerator(renderer);
	scene.environment = pmrem.fromScene(new RoomEnvironment(), 0.04).texture;

	const camera = new THREE.PerspectiveCamera(27, 2, 0.1, 120);
	const camBase = new THREE.Vector3(-1.9, 13.4, 27.8);
	const lookAt = new THREE.Vector3(-1.9, 1.0, 0);
	// Celular: câmera de "tour", perto da máquina ativa
	let tour = false;
	const tourLook = new THREE.Vector3(STATIONS[0].x, 1.1, 0);
	const tourOffset = new THREE.Vector3(4.2, 7.6, 13.4);
	const caption = root.querySelector(".plant3d-caption");
	const stepTitles = [...document.querySelectorAll(".flow-step h3")].map(h => h.textContent);

	// ------------------------------------------------------------ luzes
	scene.add(new THREE.HemisphereLight(0xdff0ee, 0x1a2328, 0.7));
	const sun = new THREE.DirectionalLight(0xfff0dc, 2.6);
	sun.position.set(9, 16, 12);
	sun.castShadow = true;
	sun.shadow.mapSize.set(small ? 1024 : 2048, small ? 1024 : 2048);
	Object.assign(sun.shadow.camera, { left: -22, right: 22, top: 13, bottom: -13, near: 1, far: 70 });
	sun.shadow.bias = -0.0004;
	sun.shadow.normalBias = 0.03;
	scene.add(sun);
	const rim = new THREE.DirectionalLight(TEAL, 1.2);
	rim.position.set(-8, 5, -12);
	scene.add(rim);
	const spot = new THREE.PointLight(0x3fe0cb, 0, 9, 1.6);
	spot.position.set(STATIONS[0].x, 3.4, 1.2);
	scene.add(spot);

	// ------------------------------------------------------------ materiais
	const std = (color, metalness, roughness, extra = {}) => {
		const m = new THREE.MeshStandardMaterial({ color, metalness, roughness, ...extra });
		m.envMapIntensity = 0.75;
		return m;
	};
	const gravel = gravelTexture();
	const M = {
		steel: std(0xd3dbde, 0.55, 0.36),
		steelDS: std(0xc4ced1, 0.5, 0.42, { side: THREE.DoubleSide }),
		facet: std(0xd8e0e2, 0.6, 0.3, { flatShading: true }),
		steelDark: std(0x55646b, 0.5, 0.5),
		frame: std(0x3a474d, 0.45, 0.55),
		concrete: std(0xa2a9ab, 0, 0.95),
		teal: std(TEAL, 0.25, 0.42),
		belt: std(0x1b2124, 0, 0.92),
		dark: std(0x0e1416, 0.1, 0.9),
		deck: std(0xffffff, 0.35, 0.6, { map: meshTexture() }),
		ground: std(0xffffff, 0, 1, { map: gravel }),
	};
	const rockMats = [0xaeb6b8, 0x9aa3a6, 0xc0c7c9].map(c => std(c, 0, 0.9, { flatShading: true }));
	const rockGeos = [11, 29, 47, 83].map(rockGeometry);

	// ------------------------------------------------------------ helpers
	const shadow = m => { m.castShadow = m.receiveShadow = true; return m; };
	const mesh = (geo, mat, parent = scene) => { const m = shadow(new THREE.Mesh(geo, mat)); parent.add(m); return m; };
	const box = (parent, mat, w, h, d, x, y, z) => { const m = mesh(new THREE.BoxGeometry(w, h, d), mat, parent); m.position.set(x, y + h / 2, z); return m; };
	const cyl = (parent, mat, rTop, rBot, h, x, y, z, seg = 40, open = false) => {
		const m = mesh(new THREE.CylinderGeometry(rTop, rBot, h, seg, 1, open), mat, parent);
		m.position.set(x, y + h / 2, z);
		return m;
	};
	const beam = (parent, a, b, r, mat, seg = 8) => {
		const d = new THREE.Vector3().subVectors(b, a);
		const m = mesh(new THREE.CylinderGeometry(r, r, d.length(), seg), mat, parent);
		m.position.copy(a).addScaledVector(d, 0.5);
		m.quaternion.setFromUnitVectors(UP, d.normalize());
		return m;
	};
	const V = (x, y, z) => new THREE.Vector3(x, y, z);
	const railing = (parent, a, b, h = 0.5) => {
		const n = Math.max(1, Math.round(a.distanceTo(b) / 0.5));
		for (let i = 0; i <= n; i++) {
			const p = a.clone().lerp(b, i / n);
			beam(parent, p, p.clone().add(V(0, h, 0)), 0.018, M.teal, 6);
		}
		beam(parent, a.clone().add(V(0, h, 0)), b.clone().add(V(0, h, 0)), 0.024, M.teal, 6);
		beam(parent, a.clone().add(V(0, h * 0.5, 0)), b.clone().add(V(0, h * 0.5, 0)), 0.016, M.teal, 6);
	};
	const rock = (size, parent = scene) => {
		const i = Math.floor(Math.random() * 4);
		const m = mesh(rockGeos[i], rockMats[i % 3], parent);
		m.scale.setScalar(size);
		m.rotation.set(Math.random() * 6, Math.random() * 6, Math.random() * 6);
		return m;
	};

	// ------------------------------------------------------------ chão
	const ground = mesh(new THREE.PlaneGeometry(90, 70), M.ground);
	ground.rotation.x = -Math.PI / 2;
	ground.castShadow = false;
	M.ground.color.set(0x5a6569);

	// Árvores em volta da planta (instanciadas: uma chamada de desenho por parte)
	(() => {
		let seed = 7;
		const rnd = () => { seed = (seed * 16807) % 2147483647; return (seed - 1) / 2147483646; };
		const spots = [];
		const add = (n, x0, x1, z0, z1, s0, s1) => {
			for (let i = 0; i < n; i++) spots.push({ x: x0 + rnd() * (x1 - x0), z: z0 + rnd() * (z1 - z0), s: s0 + rnd() * (s1 - s0) });
		};
		add(70, -32, 32, -15, -5.5, 0.7, 1.15);   // mata ao fundo
		add(9, -32, -19, -5, 5, 0.6, 1.0);        // lado esquerdo
		add(9, 20, 32, -5, 5, 0.6, 1.0);          // lado direito
		add(8, -28, 28, 5.5, 9, 0.32, 0.5);       // arbustos baixos na frente
		const n = spots.length;
		const trunkGeo = new THREE.CylinderGeometry(0.06, 0.1, 1, 6).translate(0, 0.5, 0);
		const crownGeo = new THREE.IcosahedronGeometry(0.52, 0);
		const trunks = new THREE.InstancedMesh(trunkGeo, std(0x5b4636, 0, 0.95), n);
		const crowns = new THREE.InstancedMesh(crownGeo, std(0xffffff, 0, 0.85, { flatShading: true }), n * 2);
		const greens = [0x2f4a3c, 0x36503a, 0x2b4440, 0x3e5640, 0x445a3e].map(c => new THREE.Color(c));
		const m4 = new THREE.Matrix4(), q = new THREE.Quaternion(), e = new THREE.Euler(), p = new THREE.Vector3(), sc = new THREE.Vector3();
		spots.forEach((t, i) => {
			const h = 0.9 * t.s;
			trunks.setMatrixAt(i, m4.compose(p.set(t.x, 0, t.z), q.identity(), sc.set(t.s, h, t.s)));
			const col = greens[Math.floor(rnd() * greens.length)];
			for (let k = 0; k < 2; k++) {
				const r = t.s * (k ? 0.72 : 1) * (0.9 + rnd() * 0.25);
				q.setFromEuler(e.set(rnd() * 3, rnd() * 3, rnd() * 3));
				p.set(t.x + (k ? (rnd() - 0.5) * 0.5 * t.s : 0), h + r * 0.45 + (k ? r * 0.55 : 0), t.z + (k ? (rnd() - 0.5) * 0.4 * t.s : 0));
				crowns.setMatrixAt(i * 2 + k, m4.compose(p, q, sc.set(r, r * (0.85 + rnd() * 0.2), r)));
				crowns.setColorAt(i * 2 + k, k ? col.clone().offsetHSL(0, 0, 0.05) : col);
			}
		});
		for (const im of [trunks, crowns]) { im.castShadow = im.receiveShadow = true; scene.add(im); }
	})();

	// ------------------------------------------------------------ equipamentos
	const spinning = [];   // volantes e mantos que giram
	let arm = null;        // braço rompedor do primário
	const shakers = [];    // peneiras que vibram

	// 01 — britador de mandíbula
	(function jaw() {
		const g = new THREE.Group();
		g.position.set(X.jaw, 0, 0);
		scene.add(g);
		box(g, M.concrete, 2.6, 0.8, 2.3, 0, 0, 0);
		box(g, M.steelDark, 1.9, 1.5, 1.6, 0, 0.8, 0);
		for (const dx of [-0.62, 0, 0.62]) box(g, M.frame, 0.1, 1.3, 0.06, dx, 0.9, 0.82);
		for (const z of [-0.97, 0.97]) {
			const pivot = new THREE.Group();
			pivot.position.set(0.3, 1.75, z);
			g.add(pivot);
			const disc = mesh(new THREE.CylinderGeometry(0.8, 0.8, 0.16, 48), M.teal, pivot);
			disc.rotation.x = Math.PI / 2;
			const hub = mesh(new THREE.CylinderGeometry(0.2, 0.2, 0.26, 24), M.steel, pivot);
			hub.rotation.x = Math.PI / 2;
			for (let k = 0; k < 4; k++) {
				const a = (k / 4) * Math.PI * 2;
				const hole = mesh(new THREE.CylinderGeometry(0.15, 0.15, 0.18, 20), M.dark, pivot);
				hole.rotation.x = Math.PI / 2;
				hole.position.set(Math.cos(a) * 0.48, Math.sin(a) * 0.48, Math.sign(z) * 0.01);
			}
			spinning.push({ obj: pivot, axis: "z", speed: 2.2 });
		}
		// alimentador (funil) com aro teal
		const hop = mesh(new THREE.CylinderGeometry(1.62, 0.92, 1.05, 4, 1, true), M.steelDS, g);
		hop.rotation.y = Math.PI / 4;
		hop.position.set(0, 2.3 + 0.525, 0);
		const s = 1.62 * Math.SQRT2;
		for (const [x, z, w, d] of [[0, s / 2, s, 0.09], [0, -s / 2, s, 0.09], [s / 2, 0, 0.09, s], [-s / 2, 0, 0.09, s]]) {
			box(g, M.teal, w + 0.09, 0.09, d + 0.09, x, 3.33, z);
		}
		for (let i = 0; i < 9; i++) {
			const r = rock(0.24 + Math.random() * 0.18, g);
			r.position.set((Math.random() - 0.5) * 1.3, 2.95 + Math.random() * 0.3, (Math.random() - 0.5) * 1.2);
		}

		// braço rompedor: coluna ao lado do funil, lança, antebraço e martelo
		box(g, M.concrete, 0.9, 2.6, 0.9, -1.85, 0, 0.35);
		box(g, M.steelDark, 1.2, 0.1, 1.2, -1.85, 2.6, 0.35);
		railing(g, V(-2.45, 2.7, 0.95), V(-1.25, 2.7, 0.95), 0.42);
		const base = new THREE.Group();
		base.position.set(-1.85, 2.7, 0.35);
		g.add(base);
		cyl(base, M.steelDark, 0.26, 0.32, 0.35, 0, 0, 0, 28);
		const yaw = new THREE.Group();
		yaw.position.y = 0.35;
		base.add(yaw);
		cyl(yaw, M.teal, 0.22, 0.22, 0.3, 0, 0, 0, 24);
		const boom = new THREE.Group();
		boom.position.y = 0.22;
		yaw.add(boom);
		box(boom, M.teal, 1.95, 0.2, 0.2, 0.97, -0.1, 0);
		const boomCyl = beam(boom, V(0.2, -0.22, 0.13), V(1.2, -0.05, 0.13), 0.05, M.steel, 12);
		const elbow = new THREE.Group();
		elbow.position.x = 1.95;
		boom.add(elbow);
		cyl(elbow, M.steelDark, 0.13, 0.13, 0.28, 0, -0.14, 0, 16).rotation.x = Math.PI / 2;
		box(elbow, M.teal, 1.6, 0.16, 0.16, 0.8, -0.08, 0);
		beam(elbow, V(-0.3, 0.14, 0.11), V(0.9, 0.06, 0.11), 0.04, M.steel, 12);
		const tool = new THREE.Group();
		tool.position.x = 1.6;
		elbow.add(tool);
		const hammer = cyl(tool, M.steelDark, 0.12, 0.12, 0.5, 0, 0, 0, 20);
		hammer.rotation.z = -Math.PI / 2;
		hammer.position.set(0.25, 0, 0);
		const chisel = mesh(new THREE.ConeGeometry(0.05, 0.22, 12), M.steel, tool);
		chisel.rotation.z = -Math.PI / 2;
		chisel.position.x = 0.6;
		// estacionado fora do funil: lança erguida para trás, antebraço pendurado (como na foto)
		yaw.rotation.y = 3.75;
		boom.rotation.z = 0.55;
		elbow.rotation.z = -2.05;
		arm = { yaw, boom, elbow, tool };
	})();

	// peneiras (escalpe e principal)
	function screenUnit(cx, cy, L, W, H, tilt) {
		const g = new THREE.Group();
		g.position.set(cx, cy, 0);
		g.rotation.z = -tilt;
		scene.add(g);
		box(g, M.steel, L, H, W, 0, -H / 2, 0);
		for (const z of [W / 2 + 0.02, -W / 2 - 0.02]) box(g, M.teal, L * 0.96, 0.13, 0.04, 0, -H / 2 + 0.07, z);
		const deck = mesh(new THREE.PlaneGeometry(L * 0.94, W * 0.88), M.deck, g);
		deck.rotation.x = -Math.PI / 2;
		deck.position.y = H / 2 + 0.006;
		deck.castShadow = false;
		box(g, M.steelDark, 0.24, 0.2, W + 0.3, -L * 0.12, H / 2, 0);
		for (const z of [W / 2 + 0.22, -W / 2 - 0.22]) {
			const mot = cyl(g, M.steelDark, 0.14, 0.14, 0.28, -L * 0.12, H / 2 - 0.02, z, 24);
			mot.rotation.x = Math.PI / 2;
		}
		g.updateMatrixWorld();
		for (const sx of [-1, 1]) for (const sz of [-1, 1]) {
			const p = g.localToWorld(V(sx * L * 0.4, -H / 2, sz * W * 0.42));
			beam(scene, p, p.clone().add(V(0, -0.2, 0)), 0.075, M.teal, 12);
			beam(scene, V(p.x, 0, p.z), V(p.x, p.y - 0.2, p.z), 0.07, M.frame, 8);
		}
		shakers.push({ g, base: cy });
		return g;
	}

	// pilha de material
	function pile(x, z, r, h, color, seed) {
		const geo = new THREE.ConeGeometry(r, h, 64, 10);
		const pos = geo.attributes.position;
		for (let i = 0; i < pos.count; i++) {
			const px = pos.getX(i), py = pos.getY(i), pz = pos.getZ(i);
			const a = Math.atan2(pz, px);
			const f = (py + h / 2) / h;
			if (f > 0.02 && f < 0.98) {
				const n = 1 + Math.sin(a * 7 + seed) * 0.035 + Math.sin(a * 13 + f * 9 + seed) * 0.025;
				pos.setX(i, px * n);
				pos.setZ(i, pz * n);
			}
		}
		geo.translate(0, h / 2, 0);
		geo.computeVertexNormals();
		const mat = std(color, 0, 1, { map: gravel });
		const m = mesh(geo, mat);
		m.position.set(x, 0, z);
		for (let i = 0; i < 7; i++) {
			const a = Math.random() * Math.PI * 2;
			const rr = rock(0.08 + Math.random() * 0.06);
			rr.position.set(x + Math.cos(a) * r * 1.02, 0.05, z + Math.sin(a) * r * 1.02);
		}
		return m;
	}

	// 02 — peneira de escalpe + cone secundário
	screenUnit(X.scalper, 1.95, 1.9, 1.15, 0.36, 0.2);
	pile(X.scalper + 0.2, 1.35, 0.62, 0.48, 0x9da6a9, 3);   // finos do escalpe

	function coneCrusher(x) {
		const g = new THREE.Group();
		g.position.set(x, 0, 0);
		scene.add(g);
		box(g, M.concrete, 1.7, 1.0, 1.7, 0, 0, 0);
		box(g, M.steelDark, 2.6, 0.08, 2.3, 0, 1.0, 0);
		railing(g, V(-1.28, 1.08, 1.13), V(1.28, 1.08, 1.13));
		railing(g, V(1.28, 1.08, -1.13), V(1.28, 1.08, 1.13));
		railing(g, V(-1.28, 1.08, -1.13), V(1.28, 1.08, -1.13));
		cyl(g, M.steel, 0.66, 0.66, 0.5, 0, 1.08, 0);
		cyl(g, M.teal, 0.71, 0.71, 0.13, 0, 1.56, 0);
		const mantle = cyl(g, M.facet, 0.42, 0.66, 0.64, 0, 1.69, 0, 14);
		cyl(g, M.steelDark, 0.47, 0.47, 0.08, 0, 2.31, 0);
		cyl(g, M.steelDS, 0.45, 0.27, 0.42, 0, 2.39, 0, 32, true);
		cyl(g, M.dark, 0.42, 0.42, 0.02, 0, 2.6, 0);
		box(g, M.steel, 0.58, 0.44, 0.46, 0.85, 1.08, -0.62);
		const pul = cyl(g, M.steelDark, 0.16, 0.16, 0.1, 0.85, 1.38, -0.32, 20);
		pul.rotation.x = Math.PI / 2;
		box(g, M.teal, 0.9, 0.28, 0.07, 0.42, 1.2, -0.28);
		spinning.push({ obj: mantle, axis: "y", speed: 0.6 });
		return g;
	}
	coneCrusher(X.cone1);

	// 03 — cone terciário
	coneCrusher(X.cone2);

	// 04 — peneira principal
	screenUnit(X.screen, 2.05, 3.1, 1.5, 0.56, 0.24);

	// pulmões de brita entre as etapas
	const SURGE = { r: 1.55, h: 1.45 };
	pile(X.surge1, 0, SURGE.r, SURGE.h, 0xa3acaf, 5.3);
	pile(X.surge2, 0, SURGE.r, SURGE.h, 0x98a2a5, 7.7);

	// 05 — pilhas de produto
	const PILES = [
		{ x: X.piles - 0.6, z: -1.5, r: 1.3, h: 1.25, c: 0xa7b0b3 },
		{ x: X.piles + 1.0, z: 0.1, r: 1.15, h: 1.1, c: 0x8c969a },
		{ x: X.piles - 0.8, z: 1.5, r: 1.05, h: 0.92, c: 0xc2c9cb },
	];
	PILES.forEach((p, i) => pile(p.x, p.z, p.r, p.h, p.c, i * 2.1));

	// ------------------------------------------------------------ correias
	const conveyors = [];
	function conveyor(a, b, { width = 0.5, rockSize = 0.13, count = 8, speed = 0.9 } = {}) {
		const g = new THREE.Group();
		g.position.copy(a);
		scene.add(g);
		g.lookAt(b);
		const len = a.distanceTo(b);
		const belt = mesh(new THREE.BoxGeometry(width, 0.05, len), M.belt, g);
		belt.position.z = len / 2;
		for (const sx of [-1, 1]) {
			const side = mesh(new THREE.BoxGeometry(0.06, 0.16, len), M.frame, g);
			side.position.set(sx * (width / 2 + 0.04), -0.06, len / 2);
		}
		for (const z of [0, len]) {
			const p = mesh(new THREE.CylinderGeometry(0.09, 0.09, width + 0.1, 20), M.steel, g);
			p.rotation.z = Math.PI / 2;
			p.position.set(0, -0.03, z);
		}
		railing(g, V(width / 2 + 0.14, 0, 0.15), V(width / 2 + 0.14, 0, len - 0.15), 0.42);
		g.updateMatrixWorld();
		const sideDir = V(1, 0, 0).applyQuaternion(g.quaternion);
		const up = V(0, 1, 0).applyQuaternion(g.quaternion);
		const dir = new THREE.Vector3().subVectors(b, a).normalize();
		const supports = len > 3 ? [0.32, 0.72] : [0.55];
		for (const f of supports) {
			const p = a.clone().lerp(b, f);
			if (p.y < 0.45) continue;
			const legs = [-1, 1].map(s => p.clone().addScaledVector(sideDir, s * (width / 2 + 0.04)).add(V(0, -0.13, 0)));
			for (const top of legs) beam(scene, V(top.x, 0, top.z), top, 0.035, M.frame, 6);
			const mid = (legs[0].y) * 0.5;
			beam(scene, V(legs[0].x, mid, legs[0].z), V(legs[1].x, mid, legs[1].z), 0.025, M.frame, 6);
		}
		const rocks = [];
		for (let i = 0; i < count; i++) {
			const s = rockSize * (0.75 + Math.random() * 0.5);
			rocks.push({ m: rock(s), s, t: i / count, lat: (Math.random() - 0.5) * width * 0.45, spin: (Math.random() - 0.5) * 2 });
		}
		conveyors.push({ a, dir, len, up, sideDir, rocks, speed });
	}

	const top = SURGE.h + 0.45;
	// mandíbula -> pulmão 1 -> peneira de escalpe -> cone secundário
	conveyor(V(X.jaw + 1.0, 0.55, 0), V(X.surge1 - 0.1, top, 0), { rockSize: 0.2, count: 5, speed: 0.8 });
	conveyor(V(X.surge1 + 0.2, 0.2, 0), V(X.scalper - 0.85, 2.55, 0), { rockSize: 0.19, count: 6, speed: 0.8 });
	conveyor(V(X.scalper + 0.75, 1.55, 0), V(X.cone1 - 0.15, 2.95, 0), { rockSize: 0.16, count: 5, speed: 0.8 });
	// cone secundário -> pulmão 2 -> cone terciário
	conveyor(V(X.cone1 + 0.83, 0.45, 0), V(X.surge2 - 0.1, top, 0), { rockSize: 0.13, count: 7, speed: 0.85 });
	conveyor(V(X.surge2 + 0.2, 0.2, 0), V(X.cone2 - 0.15, 2.95, 0), { rockSize: 0.12, count: 9, speed: 0.85 });
	// cone terciário -> direto para a peneira
	conveyor(V(X.cone2 + 0.83, 0.45, 0), V(X.screen - 1.35, 2.75, 0), { rockSize: 0.1, count: 9, speed: 0.9 });
	// peneira -> pilhas de produto
	PILES.forEach((p, i) => {
		conveyor(V(X.screen + 1.35, 1.42, (i - 1) * 0.45), V(p.x, p.h + 0.45, p.z), { width: 0.36, rockSize: 0.06, count: 7, speed: 0.75 });
	});

	// ------------------------------------------------------------ destaque das etapas
	const glowTex = radialTexture();
	const highlights = STATIONS.map(s => {
		const disc = new THREE.Mesh(
			new THREE.CircleGeometry(s.r, 64),
			new THREE.MeshBasicMaterial({ map: glowTex, color: TEAL, transparent: true, opacity: 0, blending: THREE.AdditiveBlending, depthWrite: false })
		);
		disc.rotation.x = -Math.PI / 2;
		disc.position.set(s.x, 0.02, s.z);
		const ring = new THREE.Mesh(
			new THREE.RingGeometry(s.r * 0.95, s.r, 96),
			new THREE.MeshBasicMaterial({ color: 0x3fe0cb, transparent: true, opacity: 0, blending: THREE.AdditiveBlending, depthWrite: false })
		);
		ring.rotation.x = -Math.PI / 2;
		ring.position.set(s.x, 0.03, s.z);
		scene.add(disc, ring);
		return { disc, ring, k: 0, anchor: V(...s.anchor) };
	});
	let active = 0;
	const setCaption = () => {
		if (!caption) return;
		caption.querySelector("span").textContent = String(active + 1).padStart(2, "0");
		caption.querySelector("strong").textContent = stepTitles[active] || "";
	};
	flow?.addEventListener("stepchange", e => { active = e.detail; setCaption(); });
	caption?.querySelectorAll(".plant3d-nav").forEach(b => b.addEventListener("click", () => {
		flow?.dispatchEvent(new CustomEvent("stepgo", { detail: active + +b.dataset.dir }));
	}));
	setCaption();

	// ------------------------------------------------------------ câmera / interação
	const pointer = new THREE.Vector2();
	const camOffset = new THREE.Vector3();
	stage.addEventListener("pointermove", e => {
		const r = stage.getBoundingClientRect();
		pointer.set(((e.clientX - r.left) / r.width) * 2 - 1, ((e.clientY - r.top) / r.height) * 2 - 1);
	});
	stage.addEventListener("pointerleave", () => pointer.set(0, 0));
	let intro = reduce ? 1 : 0;

	function resize() {
		const w = stage.clientWidth, h = stage.clientHeight;
		if (!w || !h) return;
		renderer.setSize(w, h, false);
		camera.aspect = w / h;
		tour = w < 700;
		camera.updateProjectionMatrix();
	}
	new ResizeObserver(resize).observe(stage);
	resize();

	const tmp = new THREE.Vector3();
	let time = 0;
	function update(dt) {
		time += dt;
		const motion = reduce ? 0 : 1;

		// câmera: aproximação inicial + leve deriva + paralaxe do mouse
		intro = Math.min(1, intro + dt / 2.6);
		const ease = 1 - Math.pow(1 - intro, 3);
		camOffset.lerp(V(pointer.x * 0.9 + Math.sin(time * 0.18) * 0.5 * motion, -pointer.y * 0.5, 0), 0.05);
		if (tour) {
			const st = STATIONS[active];
			tourLook.lerp(tmp.set(st.x, 1.1, st.z), Math.min(1, dt * 2.2));
			camera.position.copy(tourLook).add(tourOffset).add(V(0, 2 * (1 - ease), 5 * (1 - ease))).addScaledVector(camOffset, 0.4);
			camera.lookAt(tourLook);
		} else {
			camera.position.copy(camBase).add(V(-3 * (1 - ease), 3 * (1 - ease), 9 * (1 - ease))).add(camOffset);
			camera.lookAt(lookAt);
		}

		for (const s of spinning) s.obj.rotation[s.axis] += s.speed * dt * motion;
		if (arm && motion) {
			arm.yaw.rotation.y = 3.75 + Math.sin(time * 0.3) * 0.12;
			arm.boom.rotation.z = 0.55 + Math.sin(time * 0.45) * 0.04;
			arm.elbow.rotation.z = -2.05 + Math.sin(time * 0.6 + 1) * 0.05;
		}
		for (const s of shakers) s.g.position.y = s.base + Math.sin(time * 38) * 0.012 * motion;

		for (const c of conveyors) {
			for (const r of c.rocks) {
				r.t = (r.t + (dt * c.speed * motion) / c.len) % 1;
				const fade = Math.max(0.001, Math.min(1, r.t / 0.06, (1 - r.t) / 0.06));
				r.m.position.copy(c.a).addScaledVector(c.dir, c.len * r.t)
					.addScaledVector(c.up, 0.03 + r.s * 0.75).addScaledVector(c.sideDir, r.lat);
				r.m.scale.setScalar(r.s * fade);
				r.m.rotation.x += r.spin * dt * motion;
			}
		}

		highlights.forEach((h, i) => {
			h.k += ((i === active ? 1 : 0) - h.k) * Math.min(1, dt * 4);
			h.disc.material.opacity = 0.6 * h.k;
			h.ring.material.opacity = h.k * (0.55 + 0.3 * Math.sin(time * 3));
			h.ring.scale.setScalar(1 + 0.025 * Math.sin(time * 3));
		});
		const st = STATIONS[active];
		spot.position.lerp(tmp.set(st.x, 3.4, 1.4), Math.min(1, dt * 3));
		spot.intensity += (22 - spot.intensity) * Math.min(1, dt * 2);

		// números acompanham a projeção 3D
		const w = stage.clientWidth, h = stage.clientHeight;
		highlights.forEach((hl, i) => {
			tmp.copy(hl.anchor).project(camera);
			badges[i].style.transform = `translate(${((tmp.x + 1) / 2) * w}px, ${((1 - tmp.y) / 2) * h}px) translate(-50%, -100%)`;
			badges[i].style.opacity = Math.abs(tmp.x) < 0.92 ? 1 : 0;
		});
	}

	let running = false, last = 0;
	function frame(now) {
		if (!running) return;
		const dt = Math.min(0.05, (now - last) / 1000 || 0);
		last = now;
		update(dt);
		renderer.render(scene, camera);
		requestAnimationFrame(frame);
	}
	new IntersectionObserver(([e]) => {
		const was = running;
		running = e.isIntersecting;
		if (running && !was) { last = performance.now(); requestAnimationFrame(frame); }
	}).observe(stage);

	update(0);
	renderer.render(scene, camera);
	root.classList.add("is-3d");
	return true;
}

// ---------------------------------------------------------------- texturas e geometrias

function gravelTexture() {
	const c = document.createElement("canvas");
	c.width = c.height = 256;
	const g = c.getContext("2d");
	g.fillStyle = "#5d676b";
	g.fillRect(0, 0, 256, 256);
	for (let i = 0; i < 7000; i++) {
		const v = 60 + Math.random() * 90;
		g.fillStyle = `rgb(${v | 0},${(v + 5) | 0},${(v + 8) | 0})`;
		const s = 0.6 + Math.random() * 2.4;
		g.fillRect(Math.random() * 256, Math.random() * 256, s, s);
	}
	const t = new THREE.CanvasTexture(c);
	t.wrapS = t.wrapT = THREE.RepeatWrapping;
	t.repeat.set(16, 12);
	t.colorSpace = THREE.SRGBColorSpace;
	t.anisotropy = 4;
	return t;
}

function meshTexture() {
	const c = document.createElement("canvas");
	c.width = c.height = 128;
	const g = c.getContext("2d");
	g.fillStyle = "#30393d";
	g.fillRect(0, 0, 128, 128);
	g.strokeStyle = "#9aa6aa";
	g.lineWidth = 3;
	for (let i = 0; i <= 128; i += 16) {
		g.beginPath(); g.moveTo(i, 0); g.lineTo(i, 128); g.stroke();
		g.beginPath(); g.moveTo(0, i); g.lineTo(128, i); g.stroke();
	}
	const t = new THREE.CanvasTexture(c);
	t.wrapS = t.wrapT = THREE.RepeatWrapping;
	t.repeat.set(5, 3);
	t.colorSpace = THREE.SRGBColorSpace;
	return t;
}

function radialTexture() {
	const c = document.createElement("canvas");
	c.width = c.height = 128;
	const g = c.getContext("2d");
	const grd = g.createRadialGradient(64, 64, 0, 64, 64, 64);
	grd.addColorStop(0, "rgba(255,255,255,0.9)");
	grd.addColorStop(0.6, "rgba(255,255,255,0.25)");
	grd.addColorStop(1, "rgba(255,255,255,0)");
	g.fillStyle = grd;
	g.fillRect(0, 0, 128, 128);
	return new THREE.CanvasTexture(c);
}

function rockGeometry(seed) {
	const geo = new THREE.DodecahedronGeometry(1, 0);
	const pos = geo.attributes.position;
	const offsets = new Map();
	let s = seed;
	const rnd = () => (s = (s * 16807) % 2147483647) / 2147483647;
	for (let i = 0; i < pos.count; i++) {
		const key = `${pos.getX(i).toFixed(3)},${pos.getY(i).toFixed(3)},${pos.getZ(i).toFixed(3)}`;
		if (!offsets.has(key)) offsets.set(key, 0.72 + rnd() * 0.5);
		const k = offsets.get(key);
		pos.setXYZ(i, pos.getX(i) * k, pos.getY(i) * k * 0.82, pos.getZ(i) * k);
	}
	geo.computeVertexNormals();
	return geo;
}
