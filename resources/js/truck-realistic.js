import { mergeGeometries } from "three/addons/utils/BufferGeometryUtils.js";
import * as THREE from "three";
import { GLTFLoader } from "three/addons/loaders/GLTFLoader.js";
import { MeshoptDecoder } from "three/addons/libs/meshopt_decoder.module.js";
import { HDRLoader } from "three/addons/loaders/HDRLoader.js";
import { RoomEnvironment } from "three/addons/environments/RoomEnvironment.js";


// Volvo FMX model: CC BY 4.0; attribution accompanies the asset.
const DIRECTIONS = {
    chassis: [0, -0.08, 0], bumper: [0, -0.2, 1.5], grille: [0, 0.15, 1.65],
    hood: [0, 1.65, 0.55], roof: [0, 2.05, 0], sleeper: [0, 1.15, -0.95],
    windshield: [0, 1.1, 0.9], interior: [0, 0.6, 0],
    cab_L: [1.3, 0.7, 0], cab_R: [-1.3, 0.7, 0],
    door_L: [1.55, 0.45, 0.15], door_R: [-1.55, 0.45, 0.15],
    mirrors_L: [1.9, 0.85, 0.25], mirrors_R: [-1.9, 0.85, 0.25],
    tank_L: [1.4, -0.05, -0.2], tank_R: [-1.4, -0.05, -0.2],
};
function physicalFinish(source, assembly) {
    const name = source.name.toLowerCase();
    if (name === "carpaint") {
        const interior = assembly === "interior" || assembly === "chassis";
        return new THREE.MeshPhysicalMaterial({
            name: source.name, map: source.map, normalMap: source.normalMap,
            normalScale: source.normalScale?.clone(), roughnessMap: source.roughnessMap,
            color: new THREE.Color(0x0347bd), metalness: interior ? 0.2 : 0.62,
            roughness: interior ? 0.64 : 0.3, clearcoat: interior ? 0.08 : 0.95,
            clearcoatRoughness: 0.14, envMapIntensity: interior ? 0.7 : 1.15,
        });
    }
    const result = source.clone();
    const finishes = {
        black: [0x151b22, .25, .62], mattemetal: [0x5e6974, .8, .38],
        chrome: [0xb4bec8, 1, .23], material: [0x8b96a4, .85, .3],
        tire: [0x101216, 0, .9], interior: [0x222a34, .05, .8],
        mirror: [0x9caebe, 1, .08], blue: [0x0347bd, .4, .3],
        yellow: [0xff9a22, .25, .4], orangeglass: [0xff791c, .3, .22],
        redglass: [0x981c1c, .25, .25], clearglass: [0xa6b9cb, .65, .18],
    };
    if (finishes[name]) {
        const [color, metalness, roughness] = finishes[name];
        result.color.setHex(color); result.metalness=metalness; result.roughness=roughness;
    }
    if (/chrome|mirror|rim/.test(name)) {
        result.metalness = 1;
        result.roughness = name === "mirror" ? 0.055 : name === "rim" ? 0.26 : 0.17;
        result.envMapIntensity = 1.35;
    } else if (name === "tyre" || name === "tire") {
        result.metalness = 0; result.roughness = 0.92; result.envMapIntensity = 0.35;
    } else if (name === "glass" || name === "windowglass" || name === "darkglass") {
        result.color.set(0x102539); result.metalness = 0.62;
        result.roughness = 0.09; result.envMapIntensity = 1.5;
    } else if (name === "lamp") {
        result.color.set(0xc4d9f4); result.emissive.set(0x89baff);
        result.emissiveIntensity = 1.25; result.roughness = 0.12;
    } else if (name === "beacon") {
        result.emissive.set(0xff7419); result.emissiveIntensity = 0.65;
    }
    return result;
}
// El modelo comprimido trae atributos enteros (cuantizados). Se pasan a decimales
// antes de transformarlos; si no, las coordenadas se recortan y el camión se deforma.
function toFloatGeometry(source) {
    const geometry = source.clone();
    for (const [name, attribute] of Object.entries(geometry.attributes)) {
        const values = new Float32Array(attribute.count * attribute.itemSize);
        for (let i = 0; i < attribute.count; i++) {
            for (let c = 0; c < attribute.itemSize; c++) values[i * attribute.itemSize + c] = attribute.getComponent(i, c);
        }
        geometry.setAttribute(name, new THREE.BufferAttribute(values, attribute.itemSize));
    }
    return geometry;
}
function contactShadow() {
    const canvas = document.createElement("canvas"); canvas.width = canvas.height = 128;
    const context = canvas.getContext("2d");
    const gradient = context.createRadialGradient(64, 64, 4, 64, 64, 64);
    gradient.addColorStop(0, "rgba(0,0,0,.62)");
    gradient.addColorStop(0.45, "rgba(0,0,0,.3)");
    gradient.addColorStop(1, "rgba(0,0,0,0)");
    context.fillStyle = gradient; context.fillRect(0, 0, 128, 128);
    const shadow = new THREE.Mesh(new THREE.PlaneGeometry(11, 5.3), new THREE.MeshBasicMaterial({
        map: new THREE.CanvasTexture(canvas), transparent: true, depthWrite: false,
    }));
    shadow.rotation.x = -Math.PI / 2; shadow.position.y = 0.006;
    return shadow;
}
export function createTruckExperience(container, { onReady, onFallback } = {}) {
    let renderer;
    try {
        renderer = new THREE.WebGLRenderer({alpha:true,antialias:true,powerPreference:"high-performance"});
    } catch (error) {
        onFallback?.(error); return { update() {}, setPaused() {}, destroy() {} };
    }
    const mobile = () => innerWidth < 701;
    renderer.setPixelRatio(Math.min(devicePixelRatio, mobile() ? 1 : 1.25));
    renderer.setClearColor(0x000000, 0);
    renderer.shadowMap.enabled = false; renderer.shadowMap.type = THREE.PCFSoftShadowMap;
    renderer.toneMapping = THREE.ACESFilmicToneMapping; renderer.toneMappingExposure = 1.1;
    renderer.domElement.className = "truck-canvas"; container.append(renderer.domElement);
    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(26, 1, 0.1, 80);
    const pmrem = new THREE.PMREMGenerator(renderer);
    let environment = pmrem.fromScene(new RoomEnvironment(), 0.03);
    scene.environment = environment.texture; scene.environmentIntensity = 0.8;
    scene.environmentRotation.y = 1.3;
    const key = new THREE.DirectionalLight(0xe0eaff, 3.2);
    key.position.set(-6, 9, 7); key.castShadow = false;
    key.shadow.mapSize.set(mobile() ? 1024 : 2048, mobile() ? 1024 : 2048);
    Object.assign(key.shadow.camera, {left:-11,right:11,top:10,bottom:-10,near:.5,far:35});
    key.shadow.bias = -.0003; key.shadow.normalBias = .025; key.shadow.radius = 3; scene.add(key);
    const rim = new THREE.DirectionalLight(0x397eff, 3.7); rim.position.set(4,6,-7); scene.add(rim);
    const warm = new THREE.DirectionalLight(0xffb878,.65); warm.position.set(-7,3,-2); scene.add(warm);
    scene.add(new THREE.HemisphereLight(0xaccbff,0x07101d,.8));
    const floor = new THREE.Mesh(new THREE.PlaneGeometry(80,80),new THREE.ShadowMaterial({opacity:.45}));
    floor.rotation.x=-Math.PI/2; floor.position.y=-.015; floor.receiveShadow=true; scene.add(floor);
    const shadow=contactShadow(); scene.add(shadow);
    const vehicle=new THREE.Group(),normalized=new THREE.Group(),modelRoot=new THREE.Group();
    normalized.add(modelRoot); vehicle.add(normalized); scene.add(vehicle);
    const assemblies=[];
    let ready=false,disposed=false,visible=true,frame=0,progress=0,paused=false,contextLost=false;
    const reducedMotion=matchMedia("(prefers-reduced-motion: reduce)");
    function register(group,name,direction,rotation=[0,0,0]) {
        assemblies.push({group,name,position:group.position.clone(),quaternion:group.quaternion.clone(),delta:new THREE.Vector3(...direction),rotation:new THREE.Euler(...rotation)});
    }
    const loader=new GLTFLoader().setMeshoptDecoder(MeshoptDecoder);
    async function loadModel() {
        try {
            const result=await loader.loadAsync("/models/volvo-fmx/volvo.glb");
            if(disposed)return;
            const source=result.scene; source.updateMatrixWorld(true);
            const buckets=new Map();
            source.traverse(node=>{
                const assembly=node.userData.assembly||(/^door_[LR]$/.test(node.name)?node.name:/^wheel_[FMR][LR]$/.test(node.name)?node.name:null);
                if(!assembly)return;
                if(!buckets.has(assembly))buckets.set(assembly,[]);
                buckets.get(assembly).push(node);
            });
            for(const [name,nodes] of buckets) {
                const bounds=new THREE.Box3();nodes.forEach(node=>bounds.union(new THREE.Box3().setFromObject(node)));
                const group=new THREE.Group();group.name=name;group.position.copy(bounds.getCenter(new THREE.Vector3()));
                modelRoot.add(group);group.updateWorldMatrix(true,false);nodes.forEach(node=>group.attach(node));
                const sign=name.endsWith("L")?1:-1;
                const delta=({cab:[0,1.7,.2],glass:[0,2.1,.5],lights:[0,.2,1.6]})[name]||DIRECTIONS[name]||(name.startsWith("wheel_")?[sign*1.75,.1,.1]:[0,.4,0]);
                const rotation=name.startsWith("door_")?[0,sign*.1,0]:name==="hood"?[.035,0,0]:[0,0,0];
                register(group,name,delta,rotation);
                group.traverse(node=>{if(!node.isMesh)return;node.castShadow=node.receiveShadow=true;node.material=Array.isArray(node.material)?node.material.map(m=>physicalFinish(m,name)):physicalFinish(node.material,name);});
            }
            // Batch the imported parts by material inside each moving assembly.
            // This preserves the disassembly while avoiding hundreds of draw calls.
            for (const assembly of assemblies) {
                const group=assembly.group, batches=new Map(), originals=[];
                group.updateWorldMatrix(true,true);
                const inverse=new THREE.Matrix4().copy(group.matrixWorld).invert();
                group.traverse(node=>{
                    if(!node.isMesh || Array.isArray(node.material)) return;
                    const key=node.material.name;
                    if(!batches.has(key)) batches.set(key,{material:node.material,geometries:[]});
                    const geometry=toFloatGeometry(node.geometry);
                    geometry.applyMatrix4(new THREE.Matrix4().multiplyMatrices(inverse,node.matrixWorld));
                    batches.get(key).geometries.push(geometry); originals.push(node);
                });
                for(const batch of batches.values()) {
                    const merged=mergeGeometries(batch.geometries);
                    if(merged) group.add(new THREE.Mesh(merged,batch.material));
                    batch.geometries.forEach(geometry=>geometry.dispose());
                }
                originals.forEach(node=>node.removeFromParent());
            }

            modelRoot.updateMatrixWorld(true);
            const bounds=new THREE.Box3().setFromObject(modelRoot),center=bounds.getCenter(new THREE.Vector3());
            modelRoot.position.set(-center.x,-bounds.min.y,-center.z);normalized.rotation.y=-Math.PI/2;normalized.scale.setScalar(.94);
            await renderer.compileAsync(scene,camera);
            if(disposed)return;
            ready=true;renderer.domElement.classList.add("is-ready");onReady?.();wake();loadStudioLight();
        }catch(error){console.error("No se pudo cargar el camión",error);onFallback?.(error);}
    }
    // La luz de estudio (1,6 MB) se pide cuando el camión ya está visible, para no competir
    // con el modelo por el ancho de banda: hasta entonces ilumina RoomEnvironment.
    const loadStudioLight=()=>new HDRLoader().load("/environments/studio.hdr",texture=>{
        if(disposed){texture.dispose();return;}
        const next=pmrem.fromEquirectangular(texture);texture.dispose();environment.dispose();environment=next;scene.environment=environment.texture;wake();
    },undefined,()=>{});
    function resize(){renderer.setSize(container.clientWidth,container.clientHeight);camera.aspect=container.clientWidth/container.clientHeight;camera.updateProjectionMatrix();wake();}
    const animationRotation=new THREE.Euler(), animationQuaternion=new THREE.Quaternion();
    function draw(){
        frame=0;if(!ready||!visible||disposed||contextLost||document.hidden)return;
        const t=paused||reducedMotion.matches?0:progress,separation=Math.min(1,t*1.4);
        for(const a of assemblies){a.group.position.copy(a.position).addScaledVector(a.delta,separation);animationRotation.set(a.rotation.x*separation,a.rotation.y*separation,a.rotation.z*separation);animationQuaternion.setFromEuler(animationRotation);a.group.quaternion.copy(a.quaternion).multiply(animationQuaternion);}
        const distance=mobile()?.92+t*.16:.37+t*.16;
        camera.position.set((-15.2-t*.8)*distance,1.25+t*2.6,(8.2+t*3.8)*distance);
        camera.lookAt(mobile()?0:.5,(mobile()?1.7:1.43)+t*.2,0);
        vehicle.position.x=mobile()?0:4.8;vehicle.rotation.y=-.035+t*.035;
        shadow.position.x=vehicle.position.x;shadow.material.opacity=1-separation*.18;
        container.dataset.assemblyCount=String(assemblies.length);container.dataset.explosion=separation.toFixed(3);
        renderer.render(scene,camera);
    }
    function wake(){if(!frame&&visible&&!disposed&&!contextLost&&!document.hidden)frame=requestAnimationFrame(draw);}
    function handleContextLost(event){event.preventDefault();contextLost=true;cancelAnimationFrame(frame);frame=0;}
    function handleContextRestored(){contextLost=false;resize();wake();}
    renderer.domElement.addEventListener("webglcontextlost",handleContextLost);
    renderer.domElement.addEventListener("webglcontextrestored",handleContextRestored);
    const observer=new ResizeObserver(resize);observer.observe(container);
    const intersection=new IntersectionObserver(([entry])=>{visible=entry.isIntersecting;if(visible)wake();});intersection.observe(container);
    document.addEventListener("visibilitychange",wake);resize();camera.position.set(-12,5,14);camera.lookAt(0,1.8,0);loadModel();
    return {
        update(value){progress=THREE.MathUtils.clamp(value,0,1);wake();},
        setPaused(value){paused=value;wake();},
        destroy(){disposed=true;cancelAnimationFrame(frame);renderer.domElement.removeEventListener("webglcontextlost",handleContextLost);renderer.domElement.removeEventListener("webglcontextrestored",handleContextRestored);observer.disconnect();intersection.disconnect();document.removeEventListener("visibilitychange",wake);scene.traverse(node=>{if(!node.isMesh)return;node.geometry.dispose();(Array.isArray(node.material)?node.material:[node.material]).forEach(m=>m.dispose());});environment.dispose();pmrem.dispose();renderer.dispose();renderer.domElement.remove();},
    };
}
