axios.defaults.headers.common['token'] = global_token; // for all requests

var appEmailSend = new Vue({
	el: "#vue-content",
	data: {
		message: "Hello from Vue",
        catalogos : "",
        file : null
	},
	mounted:function(){
		this.init();
    let th=this;
    $("#tabla-catalogos").on("click", ".descargar-documento", function() {
      let self_input = $(this);
      let lote = $(this)[0];
      let id = $(lote).attr("key");
      th.getFile(id);
    });
    $("#catalogos-container").fadeOut(100);
    $("#catalogos-container").css("height","0px");

    $("#open-close-catalogos").click( function() {
      if($("#open-close-catalogos").hasClass('fa-plus'))
      {
          $("#catalogos-container").css("height","100%");
          $("#catalogos-container").fadeIn(100);
          $("#open-close-catalogos").removeClass("fa-plus");
          $("#open-close-catalogos").addClass("fa-minus");
      }
      else
      {
        $("#catalogos-container").css("height","0px");
        $("#catalogos-container").fadeOut(100);
        $("#open-close-catalogos").removeClass("fa-minus");
        $("#open-close-catalogos").addClass("fa-plus");
      }
    });
	},
	methods:{
    init:function(){
        this.getFilesToDownload();
    },
    getFilesToDownload: function()
    {
        axios
          .get(
              global_apiserver + "/public/website/recursos/"
          )
          .then(response => {
            let data = response.data.data;
            data.map((doc) => this.catalogos+="<tr><td>"+doc.NOMBRE_DOCUMENTO+"</td><td><a class='btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 descargar-documento' key='"+doc.ID+"'><i class='fa fa-download text-primary' aria-hidden='true'></i></a></td></tr>");
            $("#catalogosBody").html(this.catalogos)
          })
          .catch(function (error) {
            console.log(error);
          })
    },
    getFile: function(id)
    {
        axios
            .get(
                global_apiserver + "/public/website/recurso/?&ID="+id
            )
            .then(response => {
              if(response.data.response!="error")
              {
                let data = response.data.data;
                this.file = {"NOMBRE" : data.NOMBRE_DOCUMENTO, "ARCHIVO" : data.ARCHIVO};

                const aElement = document.createElement('a');
                aElement.setAttribute('download', this.file.NOMBRE);
                aElement.href = global_reposerver+"/public/"+this.file.ARCHIVO;
                aElement.setAttribute('target', '_blank');
                aElement.click();
                URL.revokeObjectURL(href);
              }
              else
                return toastr.error(response.data.message);
            })
            .catch(function (error) {
              console.log(error);
            })
    }
	}
})
document.getElementById('vue-content').addEventListener('submit', (ev)=>{
    ev.preventDefault();
})