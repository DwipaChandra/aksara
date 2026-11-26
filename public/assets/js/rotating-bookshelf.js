import * as THREE from "https://cdn.jsdelivr.net/npm/three@0.180.0/build/three.module.js";

const canvas = document.getElementById("bookshelf-canvas");
const stage = document.getElementById("bookshelf-stage-wrap");
const bookshelfData = document.getElementById("bookshelf-data");
const categories = JSON.parse(bookshelfData?.dataset.categories ?? "[]");
const loginUrl = bookshelfData?.dataset.loginUrl ?? "/login";

if (canvas && stage && categories.length) {
    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(34, 1, 0.1, 100);
    camera.position.set(0, 4.2, 13.8);
    camera.lookAt(0, 2.05, 0);

    const renderer = new THREE.WebGLRenderer({
        canvas,
        antialias: true,
        alpha: true,
    });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    renderer.shadowMap.enabled = true;
    renderer.shadowMap.type = THREE.PCFSoftShadowMap;
    renderer.outputColorSpace = THREE.SRGBColorSpace;
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.1;

    scene.add(new THREE.HemisphereLight(0xfff5e6, 0x343a34, 2.1));
    const keyLight = new THREE.DirectionalLight(0xffe6c1, 3.2);
    keyLight.position.set(-5, 9, 7);
    keyLight.castShadow = true;
    keyLight.shadow.mapSize.set(1024, 1024);
    keyLight.shadow.camera.left = -6;
    keyLight.shadow.camera.right = 6;
    keyLight.shadow.camera.top = 8;
    keyLight.shadow.camera.bottom = -6;
    scene.add(keyLight);
    const fillLight = new THREE.DirectionalLight(0xdce9e4, 1.25);
    fillLight.position.set(5, 4, -4);
    scene.add(fillLight);

    const shelf = new THREE.Group();
    scene.add(shelf);
    const obstacles = [];
    const bookMeshes = [];
    const labels = [];
    const booksById = new Map();
    const materialsToDispose = [];
    const radius = 3.15;
    const coreRadius = 0.3;
    const levelHeight = 1.2;
    const shelfThickness = 0.12;
    const dividerCount = 8;
    const shelfMaterial = new THREE.MeshStandardMaterial({
        color: 0x74533d,
        roughness: 0.72,
    });
    const edgeMaterial = new THREE.MeshStandardMaterial({
        color: 0x9a7454,
        roughness: 0.62,
    });
    const dividerMaterial = new THREE.MeshStandardMaterial({
        color: 0x644832,
        roughness: 0.76,
    });
    const coreMaterial = new THREE.MeshStandardMaterial({
        color: 0x45362b,
        roughness: 0.8,
    });
    const pageMaterial = new THREE.MeshStandardMaterial({
        color: 0xe9dec7,
        roughness: 0.9,
    });
    materialsToDispose.push(
        shelfMaterial,
        edgeMaterial,
        dividerMaterial,
        coreMaterial,
        pageMaterial,
    );

    function makeCanvasTexture(book, isSpine = false) {
        const textureCanvas = document.createElement("canvas");
        textureCanvas.width = 512;
        textureCanvas.height = 1024;
        const context = textureCanvas.getContext("2d");
        const baseColor = book.spineColor || "#785b45";
        context.fillStyle = baseColor;
        context.fillRect(0, 0, textureCanvas.width, textureCanvas.height);

        if (isSpine) {
            context.fillStyle = "rgba(255,255,255,.16)";
            context.fillRect(28, 54, 456, 8);
            context.fillRect(28, 948, 456, 5);
            context.save();
            context.translate(256, 512);
            context.rotate(-Math.PI / 2);
            context.fillStyle = book.textColor || "#fff9ef";
            context.textAlign = "center";
            context.font = "600 37px Georgia, serif";
            context.fillText(book.title.toLocaleUpperCase(), 0, 9, 760);
            context.restore();
        } else {
            context.fillStyle = "rgba(21,19,16,.22)";
            context.fillRect(35, 40, 442, 944);
            context.strokeStyle = "rgba(255,249,239,.65)";
            context.lineWidth = 3;
            context.strokeRect(70, 75, 372, 874);
            context.fillStyle = book.textColor || "#fff9ef";
            context.textAlign = "center";
            context.font = "600 43px Georgia, serif";
            const titleLines = wrapText(context, book.title, 350);
            titleLines.slice(0, 5).forEach((line, index) => {
                context.fillText(line, 256, 680 + index * 54);
            });
            context.font = "26px Arial, sans-serif";
            context.fillText(book.author || "Aksara", 256, 860, 340);
            context.fillStyle = "rgba(255,249,239,.72)";
            context.fillRect(217, 240, 78, 4);
            context.beginPath();
            context.arc(256, 244, 50, Math.PI, 0);
            context.strokeStyle = "rgba(255,249,239,.72)";
            context.stroke();
        }

        const texture = new THREE.CanvasTexture(textureCanvas);
        texture.colorSpace = THREE.SRGBColorSpace;
        texture.anisotropy = renderer.capabilities.getMaxAnisotropy();
        materialsToDispose.push(texture);
        return { texture, canvas: textureCanvas };
    }

    function wrapText(context, text, maxWidth) {
        const words = text.split(/\s+/);
        const lines = [];
        let line = "";
        words.forEach((word) => {
            const candidate = line ? `${line} ${word}` : word;
            if (context.measureText(candidate).width > maxWidth && line) {
                lines.push(line);
                line = word;
            } else {
                line = candidate;
            }
        });
        if (line) lines.push(line);
        return lines;
    }

    function makeLabelTexture(text) {
        const labelCanvas = document.createElement("canvas");
        labelCanvas.width = 512;
        labelCanvas.height = 112;
        const context = labelCanvas.getContext("2d");
        context.fillStyle = "rgba(31,35,30,.88)";
        context.beginPath();
        context.roundRect(5, 5, 502, 102, 20);
        context.fill();
        context.strokeStyle = "rgba(215,166,90,.9)";
        context.lineWidth = 3;
        context.stroke();
        context.fillStyle = "#fff9ef";
        context.font = "700 35px Arial, sans-serif";
        context.textAlign = "center";
        context.textBaseline = "middle";
        context.fillText(text, 256, 57, 455);
        const texture = new THREE.CanvasTexture(labelCanvas);
        texture.colorSpace = THREE.SRGBColorSpace;
        materialsToDispose.push(texture);
        return texture;
    }

    function createBook(book, categoryIndex, bookIndex, bookCount) {
        const levelY = categoryIndex * levelHeight + 0.18;
        const compartment = Math.max(
            1,
            Math.floor((bookIndex * dividerCount) / bookCount),
        );
        const arcAngle = (Math.PI * 2) / dividerCount;
        const paddingAngle = 0.075;
        const angle = (compartment + 0.5) * arcAngle;
        const bookWidth = Math.min(
            0.54,
            radius * (arcAngle - paddingAngle * 2),
        );
        const bookHeight = 0.86 + (Number(book.id) % 3) * 0.055;
        const bookThickness = book.thickness || 0.17;
        const group = new THREE.Group();
        group.position.set(
            Math.sin(angle) * (radius - 0.38),
            levelY + bookHeight / 2,
            Math.cos(angle) * (radius - 0.38),
        );
        group.rotation.y = angle - Math.PI / 2;
        group.userData = {
            bookId: book.id,
            baseAngle: group.rotation.y,
            angle,
            active: false,
            hovered: false,
        };

        const cover = makeCanvasTexture(book, false);
        const spine = makeCanvasTexture(book, true);
        const coverMaterial = new THREE.MeshStandardMaterial({
            map: cover.texture,
            color: 0xffffff,
            roughness: 0.82,
        });
        const spineMaterial = new THREE.MeshStandardMaterial({
            map: spine.texture,
            color: 0xffffff,
            roughness: 0.82,
        });
        const pageBookMaterial = pageMaterial.clone();
        const bookGeometry = new THREE.BoxGeometry(
            bookThickness,
            bookHeight,
            bookWidth,
        );
        const materials = [
            spineMaterial,
            spineMaterial,
            pageBookMaterial,
            pageBookMaterial,
            coverMaterial,
            coverMaterial,
        ];
        const mesh = new THREE.Mesh(bookGeometry, materials);
        mesh.castShadow = true;
        mesh.receiveShadow = true;
        mesh.userData.bookId = book.id;
        group.add(mesh);
        group.userData.mesh = mesh;
        group.userData.materials = materials;
        group.userData.coverCanvas = cover.canvas;
        shelf.add(group);
        bookMeshes.push(mesh);
        booksById.set(book.id, group);
        materialsToDispose.push(bookGeometry, ...materials);

        if (book.coverUrl) {
            const loader = new THREE.TextureLoader();
            loader.setCrossOrigin("anonymous");
            loader.load(
                book.coverUrl,
                (texture) => {
                    texture.colorSpace = THREE.SRGBColorSpace;
                    texture.anisotropy =
                        renderer.capabilities.getMaxAnisotropy();
                    coverMaterial.map = texture;
                    coverMaterial.needsUpdate = true;
                    materialsToDispose.push(texture);
                    const coverElement =
                        document.getElementById("bookshelf-cover");
                    if (coverElement && activeBookId === book.id)
                        coverElement.src = book.coverUrl;
                },
                undefined,
                () => {
                    // Keep the procedural cover when a remote or stored image cannot be loaded.
                },
            );
        }
    }

    function createShelfLevel(category, categoryIndex) {
        const levelY = categoryIndex * levelHeight;
        const disk = new THREE.Mesh(
            new THREE.CylinderGeometry(radius, radius, shelfThickness, 64),
            shelfMaterial,
        );
        disk.position.y = levelY;
        disk.castShadow = true;
        disk.receiveShadow = true;
        shelf.add(disk);
        obstacles.push(disk);

        const rim = new THREE.Mesh(
            new THREE.TorusGeometry(radius - 0.035, 0.045, 8, 64),
            edgeMaterial,
        );
        rim.rotation.x = Math.PI / 2;
        rim.position.y = levelY + 0.04;
        shelf.add(rim);
        obstacles.push(rim);

        for (
            let dividerIndex = 0;
            dividerIndex < dividerCount;
            dividerIndex += 1
        ) {
            const angle = (dividerIndex * Math.PI * 2) / dividerCount;
            const divider = new THREE.Mesh(
                new THREE.BoxGeometry(0.1, 0.34, radius - coreRadius - 0.12),
                dividerMaterial,
            );
            divider.position.set(
                Math.sin(angle) * ((radius + coreRadius) / 2),
                levelY + 0.22,
                Math.cos(angle) * ((radius + coreRadius) / 2),
            );
            divider.rotation.y = angle;
            divider.castShadow = true;
            shelf.add(divider);
            obstacles.push(divider);
        }

        const label = new THREE.Sprite(
            new THREE.SpriteMaterial({
                map: makeLabelTexture(category.name),
                transparent: true,
                depthTest: false,
            }),
        );
        label.scale.set(1.75, 0.38, 1);
        label.position.y = levelY + 0.53;
        label.renderOrder = 5;
        scene.add(label);
        labels.push({ sprite: label, levelY: label.position.y });

        category.books.forEach((book, bookIndex) =>
            createBook(book, categoryIndex, bookIndex, category.books.length),
        );
    }

    const core = new THREE.Mesh(
        new THREE.CylinderGeometry(
            coreRadius,
            coreRadius,
            categories.length * levelHeight + 0.35,
            32,
        ),
        coreMaterial,
    );
    core.position.y = ((categories.length - 1) * levelHeight) / 2 + 0.16;
    core.castShadow = true;
    core.receiveShadow = true;
    shelf.add(core);
    obstacles.push(core);
    categories.forEach(createShelfLevel);

    const base = new THREE.Mesh(
        new THREE.CylinderGeometry(radius + 0.16, radius + 0.16, 0.18, 64),
        edgeMaterial,
    );
    base.position.y = -0.15;
    base.castShadow = true;
    shelf.add(base);
    obstacles.push(base);

    let activeBookId = null;
    let hoveredBookId = null;
    let pointerStart = null;
    let pointerCurrent = null;
    let gestureAxis = null;
    let gestureMoved = false;
    let angularVelocity = 0;
    let pointerInCanvas = false;
    let lastInteraction = performance.now();
    const raycaster = new THREE.Raycaster();
    const pointer = new THREE.Vector2();
    const reduceMotion = window.matchMedia(
        "(prefers-reduced-motion: reduce)",
    ).matches;
    let detailTransitionTimer = null;
    const bookDialog = document.getElementById("bookshelf-book-dialog");
    const closeDialogButton = document.getElementById(
        "bookshelf-dialog-close",
    );

    function createBookPreview(book) {
        const coverCanvas = booksById.get(book.id)?.userData.coverCanvas;
        return coverCanvas ? coverCanvas.toDataURL("image/png") : "";
    }

    function updateDetails(book) {
        const detail = document.getElementById("bookshelf-detail-content");
        const cover = document.getElementById("bookshelf-cover");
        window.clearTimeout(detailTransitionTimer);
        detail?.classList.add("is-changing");
        detailTransitionTimer = window.setTimeout(
            () => {
                const rating = document.getElementById("bookshelf-rating");
                document.getElementById("bookshelf-category").textContent =
                    book.category;
                rating.textContent = book.rating
                    ? `★ ${book.rating}`
                    : "Belum dinilai";
                document.getElementById("bookshelf-title").textContent =
                    book.title;
                document.getElementById("bookshelf-author").textContent =
                    `Oleh ${book.author}`;
                document.getElementById("bookshelf-synopsis").textContent =
                    book.synopsis || "Sinopsis belum tersedia.";
                document.getElementById("bookshelf-read").href = book.actionUrl;
                cover.src = createBookPreview(book);
                cover.alt = `Sampul ${book.title}`;
                const status = document.getElementById("bookshelf-save-status");
                if (status) status.textContent = "";
                detail?.classList.remove("is-changing");
            },
            reduceMotion ? 0 : 130,
        );
    }

    function setActiveBook(bookId) {
        if (!bookId || !booksById.has(bookId)) return;
        activeBookId = bookId;
        const selected = categories
            .flatMap((category) => category.books)
            .find((book) => book.id === bookId);
        if (selected) {
            updateDetails(selected);
            if (bookDialog && !bookDialog.open) bookDialog.showModal();
        }
        lastInteraction = performance.now();
    }

    function pickBookAt(clientX, clientY) {
        const bounds = canvas.getBoundingClientRect();
        pointer.x = ((clientX - bounds.left) / bounds.width) * 2 - 1;
        pointer.y = -((clientY - bounds.top) / bounds.height) * 2 + 1;
        raycaster.setFromCamera(pointer, camera);

        // The nearest ray hit decides selection; shelf parts intentionally block books behind them.
        const intersections = raycaster.intersectObjects(
            [...obstacles, ...bookMeshes],
            false,
        );
        const firstHit = intersections[0];
        if (!firstHit || !bookMeshes.includes(firstHit.object)) return null;
        return firstHit.object.userData.bookId;
    }

    function resize() {
        const { width, height } = canvas.getBoundingClientRect();
        if (!width || !height) return;
        camera.aspect = width / height;
        camera.updateProjectionMatrix();
        renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
        renderer.setSize(width, height, false);
    }

    const resizeObserver = new ResizeObserver(resize);
    resizeObserver.observe(stage);
    resize();

    canvas.addEventListener("pointerdown", (event) => {
        pointerStart = {
            x: event.clientX,
            y: event.clientY,
            id: event.pointerId,
        };
        pointerCurrent = { x: event.clientX, y: event.clientY };
        gestureAxis = null;
        gestureMoved = false;
        angularVelocity = 0;
        lastInteraction = performance.now();
        if (event.pointerType === "mouse")
            canvas.setPointerCapture(event.pointerId);
    });

    canvas.addEventListener("pointermove", (event) => {
        if (!pointerStart || pointerStart.id !== event.pointerId) {
            if (event.pointerType === "mouse") {
                const hoveredId = pickBookAt(event.clientX, event.clientY);
                hoveredBookId = hoveredId;
                canvas.classList.toggle("has-book", Boolean(hoveredId));
            }
            return;
        }

        const deltaX = event.clientX - pointerCurrent.x;
        const deltaY = event.clientY - pointerStart.y;
        pointerCurrent = { x: event.clientX, y: event.clientY };
        const totalX = event.clientX - pointerStart.x;
        const totalY = event.clientY - pointerStart.y;
        const distance = Math.hypot(totalX, totalY);
        if (distance >= 5) gestureMoved = true;
        if (!gestureAxis && distance >= 5)
            gestureAxis =
                Math.abs(totalX) > Math.abs(totalY) ? "horizontal" : "vertical";
        if (gestureAxis === "horizontal") {
            const rotationDelta = deltaX * 0.008;
            shelf.rotation.y += rotationDelta;
            angularVelocity = rotationDelta;
            lastInteraction = performance.now();
            canvas.classList.add("is-dragging");
        }
    });

    function finishPointer(event, shouldSelectBook = true) {
        if (!pointerStart || pointerStart.id !== event.pointerId) return;
        const start = pointerStart;
        const distance = Math.hypot(
            event.clientX - start.x,
            event.clientY - start.y,
        );
        const wasHorizontalDrag = gestureAxis === "horizontal" && distance >= 5;
        if (shouldSelectBook && distance < 5 && !gestureMoved) {
            setActiveBook(pickBookAt(event.clientX, event.clientY));
        }
        if (wasHorizontalDrag) hoveredBookId = null;
        pointerStart = null;
        pointerCurrent = null;
        gestureAxis = null;
        gestureMoved = false;
        canvas.classList.remove("is-dragging");
    }

    canvas.addEventListener("pointerup", (event) => finishPointer(event));
    canvas.addEventListener("pointercancel", (event) =>
        finishPointer(event, false),
    );
    canvas.addEventListener("pointerenter", () => {
        pointerInCanvas = true;
        lastInteraction = performance.now();
    });
    canvas.addEventListener("pointerleave", (event) => {
        pointerInCanvas = false;
        if (event.pointerType === "mouse" && !pointerStart) {
            hoveredBookId = null;
            canvas.classList.remove("has-book");
        }
    });

    closeDialogButton?.addEventListener("click", () => bookDialog?.close());
    bookDialog?.addEventListener("click", (event) => {
        if (event.target === bookDialog) bookDialog.close();
    });

    const saveButton = document.getElementById("bookshelf-save");
    saveButton?.addEventListener("click", () => {
        const status = document.getElementById("bookshelf-save-status");
        if (!status) return;
        status.replaceChildren(
            document.createTextNode("Masuk untuk menyimpan buku ke koleksi. "),
        );
        const loginLink = document.createElement("a");
        loginLink.href = loginUrl;
        loginLink.textContent = "Masuk";
        status.append(loginLink);
    });

    const clock = new THREE.Clock();
    function animate() {
        const delta = Math.min(clock.getDelta(), 0.04);
        if (!pointerStart && Math.abs(angularVelocity) > 0.00005) {
            shelf.rotation.y += angularVelocity;
            angularVelocity *= Math.pow(0.92, delta * 60);
        } else if (
            !pointerStart &&
            !hoveredBookId &&
            !reduceMotion &&
            (!bookDialog || !bookDialog.open)
        ) {
            shelf.rotation.y += delta * 0.055;
        }

        labels.forEach(({ sprite, levelY }) => {
            const frontAngle = -shelf.rotation.y;
            sprite.position.set(
                Math.sin(frontAngle) * (radius + 0.08),
                levelY,
                Math.cos(frontAngle) * (radius + 0.08),
            );
        });

        booksById.forEach((group, bookId) => {
            const isActive = bookId === activeBookId;
            const isHovered = bookId === hoveredBookId && !isActive;
            const pushOut = isActive ? 0.32 : isHovered ? 0.14 : 0;
            const targetRadius = radius - 0.38 + pushOut;
            const targetX = Math.sin(group.userData.angle) * targetRadius;
            const targetZ = Math.cos(group.userData.angle) * targetRadius;
            const targetRotation = isActive
                ? -shelf.rotation.y
                : group.userData.baseAngle;
            group.position.x = THREE.MathUtils.lerp(
                group.position.x,
                targetX,
                0.12,
            );
            group.position.z = THREE.MathUtils.lerp(
                group.position.z,
                targetZ,
                0.12,
            );
            group.rotation.y = THREE.MathUtils.lerp(
                group.rotation.y,
                targetRotation,
                0.12,
            );
            group.userData.mesh.material.forEach((material) => {
                material.emissive.set(
                    isHovered || isActive ? 0x30200c : 0x000000,
                );
                material.emissiveIntensity = isHovered
                    ? 0.22
                    : isActive
                      ? 0.12
                      : 0;
            });
        });

        renderer.render(scene, camera);
        requestAnimationFrame(animate);
    }

    animate();

    window.addEventListener(
        "pagehide",
        () => {
            resizeObserver.disconnect();
            materialsToDispose.forEach((resource) => resource.dispose?.());
            renderer.dispose();
        },
        { once: true },
    );
} else if (canvas) {
    canvas.hidden = true;
    document.getElementById("bookshelf-empty")?.removeAttribute("hidden");
}
