axios.defaults.headers.common['token'] = global_token; // for all requests
var appEmailSend = new Vue({
	el: "#vue-content",
	data: {
		message: "Hello from Vue"
	},
	methods:{
		enviar_mensaje: function(){
			var params = "?";
            if ($("#txtNombre").val() == "") { return Swal.fire('¡Error!', 'Debes de llenar todos los campos', 'error'); }
            if ($("#txtApellidos").val() == "") { return Swal.fire('¡Error!', 'Debes de llenar todos los campos', 'error'); }
            if ($("#txtEmail").val() == "") { return Swal.fire('¡Error!', 'Debes de llenar todos los campos', 'error'); }
            if ($("#txtNumero").val() == "") { return Swal.fire('¡Error!', 'Debes de llenar todos los campos', 'error'); }
            if ($("#ccomment").val() == "") { return Swal.fire('¡Error!', 'Debes de llenar todos los campos', 'error'); }
            params = params + "nombre=" + $("#txtNombre").val();
            params = params + "&apellidos=" +$("#txtApellidos").val();
            params = params + "&celular=" +$("#txtNumero").val();
            params = params + "&correo=" + $("#txtEmail").val();
            params = params + "&mensaje=" + $("#ccomment").val().replace(/\n/g, "<br/>");
            axios
                .get(
                    global_apiserver + "/public/website/sendmail/"+params
                )
                .then(response => {
                  console.log(response.data.data);
                  if (response.data.response == "ok"){
                    Swal.fire('¡Muy bien!', 'Se ha enviado tu mensaje', 'success');
                    $("#txtNombre").val("");
                    $("#txtApellidos").val("");
                    $("#txtNumero").val("");
                    $("#txtEmail").val("");
                    $("#ccomment").val("");
                  }
                })
                .catch(function (error) {
                  console.log(error);
                })
		}
	}
})

var filtrarPropiedades = new Vue({
  el: "#vue-content-filtro",
  data: {
    no_Habitaciones_Banios: [1,2,3,4,5,6,7,8],
    searchText: '',
    propertyType: '',
    municipio: '',
    status: '',
    nHabitaciones: '',
    nBanios: '',
    min_size: 0,
    max_size: 2500,
    t_min_size: '',
    t_max_size: '',
    min_size_cons: 0,
    max_size_cons: 1000,
    t_min_size_cons: '',
    t_max_size_cons: '',
    min_price: 0,
    max_price: 30000000,
    t_min_price: '',
    t_max_price: '',
    arrayEspacios: [],
    espacios: ''
  },
  mounted: function () {
    this.setLeftValue();
    this.setRightValue();
    this.setLeftValueS();
    this.setRightValueS();
    this.setLeftValueP();
    this.setRightValueP();
  },
  methods: {
    filtroAvanzado() {
      $(".explore__form-checkbox-list").toggleClass("filter-block");
    },
    buscar() {
      //console.log(this.searchText);
      this.propertyType = document.getElementById("idPropertyType").value;
      //console.log(this.propertyType);
      this.municipio = document.getElementById("idMunicipio").value;
      //console.log(this.municipio);
      this.status = (this.$el.querySelector(".status > li.selected") == null) ? "" : this.$el.querySelector(".status > li.selected").textContent.trim();
      //console.log(this.status);
      this.nHabitaciones = (this.$el.querySelector(".hab > li.selected") == null) ? "" : this.$el.querySelector(".hab > li.selected").textContent.trim();
      //console.log(this.nHabitaciones);
      this.nBanios = (this.$el.querySelector(".banio > li.selected") == null) ? "" : this.$el.querySelector(".banio > li.selected").textContent.trim();
      //console.log(this.nBanios);
      if(document.getElementById("input-left").min == this.min_size){
        var min_size = '';
        //console.log(min_size);
        //console.log(this.min_size);
      }else{
        var min_size = this.min_size;
        //console.log(min_size);
        //console.log(this.min_size);
      }

      if(document.getElementById("input-left").max == this.max_size){
        var max_size = '';
        //console.log(max_size);
        //console.log(this.max_size);
      }else{
        var max_size = this.max_size;
        //console.log(max_size);
        //console.log(this.max_size);
      }

      if(document.getElementById("input-left-s").min == this.min_size_cons){
        var min_size_cons = '';
      }else{
        var min_size_cons = this.min_size_cons;
      }

      if(document.getElementById("input-left-s").max == this.max_size_cons){
        var max_size_cons = '';
      }else{
        var max_size_cons = this.max_size_cons;
      }

      if(document.getElementById("input-left-p").min == this.min_price){
        var min_price = '';
        //console.log(min_price);
        //console.log(this.min_price);
      }else{
        var min_price = this.min_price;
        //console.log(min_price);
        //console.log(this.min_price);
      }

      if(document.getElementById("input-left-p").max == this.max_price){
        var max_price = '';
        //console.log(max_price);
        //console.log(this.max_price);
      }else{
        var max_price = this.max_price;
        //console.log(max_price);
        //console.log(this.max_price);
      }
      //console.log(this.arrayEspacios);
      if(this.arrayEspacios.length > 0){
        this.espacios = '[';
        this.arrayEspacios.forEach(element => this.espacios += "'" + element + "',");
        this.espacios = this.espacios.substring(0, this.espacios.length - 1);
        this.espacios += ']';
      }else{
        this.espacios = '';
      }
      //console.log(this.espacios);
      location.href = `./listado-list?pagina=1&b=${this.searchText}&c=${this.status}&s=${this.propertyType}&h=${this.nHabitaciones}&w=${this.nBanios}&p1=${min_price}&p2=${max_price}&t1=${min_size}&t2=${max_size}&s1=${min_size_cons}&s2=${max_size_cons}&m=${this.municipio}&e=${this.espacios}&order=`;
    },
    setLeftValue(){
      const inputLeft = document.getElementById("input-left");
      const thumbLeft = document.querySelector(".slider > .thumb.left");
      const range = document.querySelector(".slider > .range");
      const _this = inputLeft;
      const [min, max] = [parseInt(_this.min), parseInt(_this.max)];
      
      this.min_size = Math.min(parseInt(this.min_size), parseInt(this.max_size));

      const percent = ((this.min_size - min) / (max - min)) * 100;
      thumbLeft.style.left = percent + "%";
      range.style.left = percent + "%";
      this.t_min_size = this.min_size + " m²";
    },
    setRightValue(){
      const inputRight = document.getElementById("input-right");
      const thumbRight = document.querySelector(".slider > .thumb.right");
      const range = document.querySelector(".slider > .range");
      const _this = inputRight;
      const [min, max] = [parseInt(_this.min), parseInt(_this.max)];

      this.max_size = Math.max(parseInt(this.max_size), parseInt(this.min_size));

      const percent = ((this.max_size - min) / (max - min)) * 100;
      thumbRight.style.right = 100 - percent + "%";
      range.style.right = 100 - percent + "%";
      this.t_max_size = this.max_size + " m²";
    },
    setLeftValueS(){
      const inputLeft = document.getElementById("input-left-s");
      const thumbLeft = document.querySelector(".slider > .thumb.left.cons");
      const range = document.querySelector(".slider > .range.cons");
      const _this = inputLeft;
      const [min, max] = [parseInt(_this.min), parseInt(_this.max)];
      
      this.min_size_cons = Math.min(parseInt(this.min_size_cons), parseInt(this.max_size_cons));

      const percent = ((this.min_size_cons - min) / (max - min)) * 100;
      thumbLeft.style.left = percent + "%";
      range.style.left = percent + "%";
      this.t_min_size_cons = this.min_size_cons + " m²";
    },
    setRightValueS(){
      const inputRight = document.getElementById("input-right-s");
      const thumbRight = document.querySelector(".slider > .thumb.right.cons");
      const range = document.querySelector(".slider > .range.cons");
      const _this = inputRight;
      const [min, max] = [parseInt(_this.min), parseInt(_this.max)];

      this.max_size_cons = Math.max(parseInt(this.max_size_cons), parseInt(this.min_size_cons));

      const percent = ((this.max_size_cons - min) / (max - min)) * 100;
      thumbRight.style.right = 100 - percent + "%";
      range.style.right = 100 - percent + "%";
      this.t_max_size_cons = this.max_size_cons + " m²";
    },
    setLeftValueP(){
      const inputLeft = document.getElementById("input-left-p");
      const thumbLeft = document.querySelector(".slider > .thumb.left.price");
      const range = document.querySelector(".slider > .range.price");
      const _this = inputLeft;
      const [min, max] = [parseInt(_this.min), parseInt(_this.max)];
      
      this.min_price = Math.min(parseInt(this.min_price), parseInt(this.max_price));

      const percent = ((this.min_price - min) / (max - min)) * 100;
      thumbLeft.style.left = percent + "%";
      range.style.left = percent + "%";
      this.t_min_price = "$" + this.min_price.toString().replace(/(\d)(?=(\d\d\d)+(?!\d))/g, "$1,");
    },
    setRightValueP(){
      const inputRight = document.getElementById("input-right-p");
      const thumbRight = document.querySelector(".slider > .thumb.right.price");
      const range = document.querySelector(".slider > .range.price");
      const _this = inputRight;
      const [min, max] = [parseInt(_this.min), parseInt(_this.max)];

      this.max_price = Math.max(parseInt(this.max_price), parseInt(this.min_price));

      const percent = ((this.max_price - min) / (max - min)) * 100;
      thumbRight.style.right = 100 - percent + "%";
      range.style.right = 100 - percent + "%";
      this.t_max_price = "$" + this.max_price.toString().replace(/(\d)(?=(\d\d\d)+(?!\d))/g, "$1,");
    }
  }
})

document.getElementById('vue-content').addEventListener('submit', (ev)=>{
    ev.preventDefault();
})
