function compressImage({file, maxWidth = 800, quality = 0.7}) {
    return new Promise((resolve, reject) => {
      if (!file || !file.type.startsWith("image/")) {
        return reject("El archivo no es una imagen.");
      }
  
      const reader = new FileReader();
      reader.readAsDataURL(file);
      reader.onload = function (e) {
        const img = new Image();
        img.src = e.target.result;
        img.onload = function () {
          const canvas = document.createElement("canvas");
          const ctx = canvas.getContext("2d");
  
          // Ajustar tamaño si es necesario
          let width = img.width;
          let height = img.height;
          if (width > maxWidth) {
            height *= maxWidth / width;
            width = maxWidth;
          }
  
          canvas.width = width;
          canvas.height = height;
          ctx.drawImage(img, 0, 0, width, height);
  
          // Convertir a Blob (JPEG comprimido)
          canvas.toBlob(
            (blob) => {
              if (!blob) return reject("Error al comprimir la imagen.");
  
              const compressedFile = new File([blob], "compressed.jpg", {
                type: "image/jpeg",
                lastModified: Date.now(),
              });
  
              resolve(compressedFile);
            },
            "image/jpeg",
            quality
          );
        };
      };
  
      reader.onerror = () => reject("Error al leer la imagen.");
    });
  }

  globalThis.compressImage = compressImage;
  