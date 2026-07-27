/**
 * ===================================
 * THREE.JS HERO ANIMATION
 * ===================================
 */

let scene, camera, renderer, particles, tree;

function initThreeHero() {
    const container = document.getElementById('hero-canvas');
    if (!container) return;
    
    // Check if Three.js is loaded
    if (typeof THREE === 'undefined') {
        console.log('⚠️ Three.js not loaded, skipping hero animation');
        return;
    }
    
    console.log('✅ Three.js Hero Initialized');
    
    // Scene setup
    scene = new THREE.Scene();
    
    // Camera setup
    camera = new THREE.PerspectiveCamera(
        75,
        window.innerWidth / window.innerHeight,
        0.1,
        1000
    );
    camera.position.z = 30;
    
    // Renderer setup
    renderer = new THREE.WebGLRenderer({ 
        alpha: true, 
        antialias: true 
    });
    renderer.setSize(window.innerWidth, window.innerHeight);
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    container.appendChild(renderer.domElement);
    
    // Create particles
    createParticles();
    
    // Create abstract tree
    createAbstractTree();
    
    // Handle resize
    window.addEventListener('resize', onWindowResize, false);
    
    // Start animation loop
    animate();
}

function createParticles() {
    const particleCount = 500;
    const geometry = new THREE.BufferGeometry();
    const positions = new Float32Array(particleCount * 3);
    const colors = new Float32Array(particleCount * 3);
    
    for (let i = 0; i < particleCount * 3; i += 3) {
        // Position
        positions[i] = (Math.random() - 0.5) * 100;
        positions[i + 1] = (Math.random() - 0.5) * 100;
        positions[i + 2] = (Math.random() - 0.5) * 100;
        
        // Color (green shades)
        colors[i] = 0.1 + Math.random() * 0.2;     // R
        colors[i + 1] = 0.6 + Math.random() * 0.4; // G
        colors[i + 2] = 0.2 + Math.random() * 0.2; // B
    }
    
    geometry.setAttribute('position', new THREE.BufferAttribute(positions, 3));
    geometry.setAttribute('color', new THREE.BufferAttribute(colors, 3));
    
    const material = new THREE.PointsMaterial({
        size: 0.5,
        vertexColors: true,
        transparent: true,
        opacity: 0.8
    });
    
    particles = new THREE.Points(geometry, material);
    scene.add(particles);
}

function createAbstractTree() {
    const treeGroup = new THREE.Group();
    
    // Trunk
    const trunkGeometry = new THREE.CylinderGeometry(0.5, 0.8, 8, 8);
    const trunkMaterial = new THREE.MeshBasicMaterial({ 
        color: 0x22c55e,
        transparent: true,
        opacity: 0.6
    });
    const trunk = new THREE.Mesh(trunkGeometry, trunkMaterial);
    treeGroup.add(trunk);
    
    // Foliage layers
    const foliageLevels = [
        { y: 4, radius: 3, height: 3 },
        { y: 6, radius: 2.5, height: 2.5 },
        { y: 7.5, radius: 2, height: 2 }
    ];
    
    foliageLevels.forEach(level => {
        const foliageGeometry = new THREE.ConeGeometry(level.radius, level.height, 8);
        const foliageMaterial = new THREE.MeshBasicMaterial({
            color: 0x4ade80,
            transparent: true,
            opacity: 0.5
        });
        const foliage = new THREE.Mesh(foliageGeometry, foliageMaterial);
        foliage.position.y = level.y;
        treeGroup.add(foliage);
    });
    
    tree = treeGroup;
    scene.add(tree);
}

function onWindowResize() {
    if (!camera || !renderer) return;
    
    camera.aspect = window.innerWidth / window.innerHeight;
    camera.updateProjectionMatrix();
    renderer.setSize(window.innerWidth, window.innerHeight);
}

function animate() {
    requestAnimationFrame(animate);
    
    const time = Date.now() * 0.001;
    
    // Rotate particles slowly
    if (particles) {
        particles.rotation.y = time * 0.05;
        particles.rotation.x = Math.sin(time * 0.1) * 0.1;
    }
    
    // Animate tree
    if (tree) {
        tree.rotation.y = time * 0.1;
        tree.scale.y = 1 + Math.sin(time * 0.5) * 0.05;
    }
    
    // Subtle camera movement
    if (camera) {
        camera.position.x = Math.sin(time * 0.2) * 2;
        camera.position.y = Math.cos(time * 0.15) * 2;
        camera.lookAt(scene.position);
    }
    
    renderer.render(scene, camera);
}

// Cleanup function
function cleanupThreeHero() {
    if (renderer) {
        renderer.dispose();
    }
    if (scene) {
        while(scene.children.length > 0) { 
            scene.remove(scene.children[0]); 
        }
    }
}

// Export for external use
if (typeof module !== 'undefined' && module.exports) {
    module.exports = { initThreeHero, cleanupThreeHero };
}
