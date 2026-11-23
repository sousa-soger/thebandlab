import * as THREE from 'three';
import SceneBase from './scene-base';

export default class InstrumentSculpture extends SceneBase {
    mount() {
        this.color = new THREE.Color(this.options.color);
        this.group = new THREE.Group();
        const forms = [
            new THREE.TorusKnotGeometry(1.55, .22, this.options.lowPower ? 90 : 180, 14, 2, 5),
            new THREE.TorusGeometry(2.35, .035, 8, 140),
            new THREE.TorusGeometry(2.8, .022, 8, 160),
        ];
        forms.forEach((geometry, index) => {
            const material = new THREE.MeshBasicMaterial({ color: this.color, wireframe: index === 0, transparent: true, opacity: index === 0 ? .28 : .18 });
            const mesh = new THREE.Mesh(geometry, material);
            mesh.rotation.set(index * .45, index * .5, index * .2);
            this.group.add(mesh);
        });
        this.scene.add(this.group);
        this.camera.position.z = 7.4;
    }

    render(time, delta, pointer) {
        if (this.paused) return;
        this.group.rotation.y = time * .08 + pointer.x * .16;
        this.group.rotation.x += (pointer.y * .11 - this.group.rotation.x) * Math.min(delta * 1.5, 1);
        this.group.children.forEach((mesh, index) => { mesh.rotation.z = time * (.025 + index * .012) * (index % 2 ? -1 : 1); });
        this.renderer.render(this.scene, this.camera);
    }
}
