axios.defaults.headers.common['token'] = global_token;
    
const colorNames = {
  es: {
    Morado: 'Morado',
    Amarillo: 'Amarillo',
    Azul: 'Azul',
    Rojo: 'Rojo',
    Rosa: 'Rosa',
    Verde: 'Verde',
    Negro: 'Negro',
    Blanco: 'Blanco'
  },
  de: {
    Morado: 'Lila',
    Amarillo: 'Gelb',
    Azul: 'Blau',
    Rojo: 'Rot',
    Rosa: 'Rosa',
    Verde: 'Grün',
    Negro: 'Schwarz',
    Blanco: 'Weiß'
  },
  en: {
    Morado: 'Purple',
    Amarillo: 'Yellow',
    Azul: 'Blue',
    Rojo: 'Red',
    Rosa: 'Pink',
    Verde: 'Green',
    Negro: 'Black',
    Blanco: 'White'
  }
};

var app = new Vue({
	el: '#vue-content',
	data: {
    language: "es",
    text: {},
		usuario: null,
		user_data: user_data,
		qrcode:{},
		qrcode2:{},
		permalink:"",
		nombre:"",
		customer:"",
		cliente:{NOMBRE:""},
    textCustom: ""
	},
  computed:{
    //Usar el lenguaje de colornames que venga depende el lenguaje
    translatedColors() {
        return colorNames[this.language];
      },
      translatedUserColor: {
        get() {
          return this.translateColor(this.user_data.COLOR, this.language);
        },
        set(newColor) {
          this.user_data.COLOR = this.translateColor(newColor, this.detectarIdioma(newColor));
        }
      }
  },
  watch:{
    language(newLang) {
      this.user_data.COLOR = this.translateColor(this.user_data.COLOR, newLang);
    }
  },
	mounted: function() {
		$('.image-popup-premium').magnificPopup({
      type: 'image',
      closeOnContentClick: true,
      closeBtnInside: true,
      fixedContentPos: true,
      mainClass: 'mfp-no-margins mfp-with-zoom', // class to remove default margin from left and right side
      image: {
        verticalFit: true
      },
      zoom: {
        enabled: true,
        duration: 300 // don't foget to change the duration also in CSS
      }
    });
    this.Trans();
    MicroModal.init();
    
		th =this;
		if(usuario) this.usuario = usuario;
		
    this.qrcode.init = new QRCode(document.getElementById("qr-buzz-modal"));
		this.qrcode2.init = new QRCode(document.getElementById("qr-buzz-user"), {
      width : 50,
      height : 50
    });
		this.generar_qr(usuario)
    this.getButtonText();
    this.user_data.COLOR = this.translateColor(this.user_data.COLOR, this.language);
	},
	methods: {
    detectarIdioma(color) {
      for (const lang in colorNames) {
        for (const value of Object.values(colorNames[lang])) {
          if (value.toLowerCase() === color.toLowerCase()) {
            return lang;
          }
        }
      }
      return 'en'; // Default to English if not found
    },
    translateColor(color, targetLang) {
      const sourceLang = this.detectarIdioma(color);
      for (const [key, value] of Object.entries(colorNames[sourceLang])) {
        if (value.toLowerCase() === color.toLowerCase()) {
          return colorNames[targetLang][key];
        }
      }
      return color; // Devuelve el color original si no se encuentra
    },
    getButtonText() {
      axios.get(global_apiserver + "/public/buzzmexico/usuario/?usuario=" + this.usuario)
				.then(response => {
					if(response.data.response === "error") return toast.error("Usuario no encontrado");
					let {
						CUSTOM_SAVE_CONTACT
					} =  response.data.data;
          this.textCustom = CUSTOM_SAVE_CONTACT;
          console.log(CUSTOM_SAVE_CONTACT);
          console.log(this.textCustom);
				})
				.catch(error => {
					console.log(error);
			});
    },
    setCookieLang(lang) {
      var date = new Date();
      date.setTime(date.getTime() + 90 * 24 * 60 * 60 * 1000);
      console.log("Setting lang cookie to: " + lang); // Debug statement
      document.cookie = "Lang=" + lang + "; expires=" + date.toUTCString() + ";path=/";
    },
    getCookiesLang(){
      var lang = "";
      document.cookie.split('; ').forEach(
          function(cookie) {
              if (cookie == "Lang=es" || cookie == "Lang=en" || cookie == "Lang=de") {
                lang = cookie;
              }
          }
      );

      if (lang == "" ) {
        lang = "Lang=es";
        this.setCookieLang("es");
      }

      return lang;
    },
    getNewTransLink() {
      var lang = this.getCookiesLang();
      if (lang == "Lang=es") {
        this.language = "es";
        console.log(global_apiserver.slice(0, -3) + "sitio/publish/buzzmexico.com/tarjeta/text_spanish.json");
        return global_apiserver.slice(0, -3) + "sitio/publish/buzzmexico.com/tarjeta/text_spanish.json";
        //return "./text_spanish.json";
    } else if (lang == "Lang=en") {
        this.language = "en";
        return global_apiserver.slice(0, -3) + "sitio/publish/buzzmexico.com/tarjeta/text_english.json";
    } else if (lang == "Lang=de") {
        this.language = "de";
        return global_apiserver.slice(0, -3) + "sitio/publish/buzzmexico.com/tarjeta/text_german.json";
    }
    },
    ChangeTrans() {
      console.log(this.language);
      this.setCookieLang(this.language);
      this.Trans();
    },
    Trans() {
      var file = this.getNewTransLink();
      axios.get(file)
      .then(response => {
          console.log(response.data);
          if (response.status == 200) {
              this.text = response.data;
              this.text = this.text[10]
          }
      })
      .catch(error => {
          console.log(error);
      })
    },
    abrir_qr: function () {
      MicroModal.show("modal__qr");
      let link = `https://hola.buzz/c/${this.usuario}`;
			this.qrcode.init.makeCode(link);
			this.qrcode.link = link;
    },
		generar_qr: async function(permalink) {
			let link = `https://hola.buzz/c/${permalink}`;
			this.qrcode2.init.makeCode(link);
			this.qrcode2.link = link;
		},
		descargar_qr: function() {
      let uri = document.querySelector('#qr-buzz-modal').querySelector('img').src;
      let link = document.createElement("a");
      link.download = this.usuario.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").replaceAll(" ", "-") + '.jpg';
      link.href = uri;
      document.getElementById("qr-buzz-modal").appendChild(link);
      link.click();
      document.getElementById("qr-buzz-modal").removeChild(link);
      delete link;
    },
    abrir_contacto: function(){
      if(!usuario) return;
			axios.get(global_apiserver + "/public/buzzmexico/usuario/?usuario=" + this.usuario)
				.then(response => {
					if(response.data.response === "error") return toast.error("Usuario no encontrado");
					let {
						NOMBRE,
						PERMALINK,
						EMAIL,
						PUESTO,
						FOTO,
						TELEFONO
					} = response.data.data;
					window.open(`https://wa.me/52${TELEFONO}`,'_blank');
				})
				.catch(error => {
					console.log(error);
			});
    },
		guardar_contacto: async function() {
			if(!usuario) return;
			axios.get(global_apiserver + "/public/buzzmexico/usuario/?usuario=" + this.usuario)
        .then(async response => {
          if (response.data.response === "error") return toast.error("Usuario no encontrado");
          let {
            NOMBRE,
            PERMALINK,
            EMAIL,
            EMAIL_2,
            EMPRESA,
            FOTO,
            TELEFONO,
            TELEFONO_2,
            FECHA_NACIMIENTO,
            PAGINA_WEB,
            TIPO,
          } = response.data.data;
          console.table(response.data.data);
          
          if (!(/^((?!chrome|android).)*safari/i.test(navigator.userAgent)))
          {
              let imagen64F = '';
              if (FOTO) {
                let resImagen = await axios.get(global_apiserver + "/public/buzzmexico/imagen/base64/?imagen=" + FOTO);
                let { data: imagen_base64 = false } = resImagen.data;
                imagen64F = imagen_base64;
              }
              const vcard = "BEGIN:VCARD\n" +
              "VERSION:3.0\n" + 
              "N;CHARSET=utf-8:" + (NOMBRE) + ";;;\n"+
              "FN;CHARSET=utf-8:" + NOMBRE +
              (EMPRESA? '\nORG;CHARSET=utf-8:' + EMPRESA : '') +
              // "\nEMAIL;TYPE=INTERNET:" + EMAIL +
              (EMAIL_2? '\nEMAIL;TYPE=INTERNET;TYPE=WORK:' + EMAIL_2 : '') +
              "\nTEL;TYPE=CELL:" + TELEFONO +
              (TELEFONO_2? '\nTEL;TYPE=CELL;TYPE=WORK:' + TELEFONO_2 : '') +
              (FECHA_NACIMIENTO? '\nBDAY:' + FECHA_NACIMIENTO : '')+
              (PAGINA_WEB? '\nURL:' + PAGINA_WEB : '') +
              (imagen64F != ''? '\nPHOTO;ENCODING=b;TYPE=JPEG:' + imagen64F : '') +
              "\nEND:VCARD";

              const downloadLink = document.createElement("a");
              downloadLink.href = "data:text/vcard;charset=utf-8," + encodeURIComponent(vcard);
              downloadLink.download = `${PERMALINK.normalize("NFD").replace(/[\u0300-\u036f]/g, "")}.vcf`;
              document.body.appendChild(downloadLink);
              downloadLink.click();
          }
          else
          {
              let VCard = window.vcardcreator.default;
              let buzzVCard = new VCard();
              buzzVCard
                .addName(apellidos = "", NOMBRE, adicional = "", prefix = "", suffix = "")
                .addPhoneNumber(TELEFONO, 'PREF;CELL;VOICE')
                .addURL(`https://hola.buzz/c/${PERMALINK}`);
              if(TELEFONO_2) buzzVCard.addPhoneNumber(TELEFONO_2,);
              if(EMAIL_2) buzzVCard.addEmail(EMAIL_2, 'PREF;INTERNET;HOME');
              if(FECHA_NACIMIENTO) buzzVCard.addBirthday(FECHA_NACIMIENTO);
              if(PAGINA_WEB) buzzVCard.addURL(PAGINA_WEB);
              if(EMPRESA) buzzVCard.addCompany(EMPRESA);
              if (FOTO){
                let resImagen = await axios.get(global_apiserver + "/public/buzzmexico/imagen/base64/?imagen=" + FOTO);
                let { data: imagen_base64 = false } = resImagen.data;
                if(imagen_base64) {
                  buzzVCard.addPhoto(imagen_base64, 'jpeg');
                }
              }
              const linkElement = document.createElement("a");
              var file = new File([buzzVCard], `${PERMALINK.normalize("NFD").replace(/[\u0300-\u036f]/g, "")}.vcf`, { type: 'text/vcard' });
              var url = URL.createObjectURL(file);
              linkElement.href = url;
              linkElement.download = file.name;
              document.body.appendChild(linkElement);
              linkElement.click();
              document.body.removeChild(linkElement);
          }

          // DESCARGA dos
          // let blob = new Blob([buzzVCard.toString()], { type: "text/x-vcard;charset=utf-8" });
          //   let link = document.createElement("a");
          //   link.href = URL.createObjectURL(blob);
          //   link.download = `${PERMALINK.normalize("NFD").replace(/[\u0300-\u036f]/g, "")}.vcf`;
          //   link.click();
					console.log('✅✅✅✅✅✅✅✅✅');

			}).catch(error => {
				console.log(error);
			});
		},
		abrirLinkContactame() {
      let linkOpen = '';
			console.log("abrir contactame", this.user_data); 
      let tipo = this.user_data.CONTACTAME.tipo.toLowerCase();     
      if(tipo === 'whatsapp') {
        const link = this.user_data.CONTACTAME.link.replaceAll(' ', '');
        linkOpen = `https://wa.me/${link}?text=${user_data.CONTACTAME.saludo_contacto}`
      } else if(tipo === 'otro'){        
        linkOpen = this.user_data.CONTACTAME.link;
      } else if(tipo === 'mail' || tipo === 'correo electrónico'){
        linkOpen = `mailto:${this.user_data.CONTACTAME.link}`;        
      }
      window.open(linkOpen);
    },
	}
});