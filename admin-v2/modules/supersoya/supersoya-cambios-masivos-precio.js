axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        datosProd: [],
        selectedOption1: 'Todo',
        selectedOption2: 'Todo',
        cambiosIncremento: false,
        cambiosDecremento: false,
        datosNuevos: {},
    },
    mounted: async function(){
        let th = this;
        console.log("Ok Vue");
        moment.locale('es-MX');
    },
    methods: {
          fechaExcelAFormatoJS: function (serial) {
            const utcDays = Math.floor(serial);
            var jsDate = new Date(Date.UTC(1900, 0, utcDays - 0, 0, 0, 0, 0));
            if(jsDate=="Invalid Date")
                return "-";
            else{
                const day = String(jsDate.getDate()).padStart(2, '0');
                const month = String(jsDate.getMonth() + 1).padStart(2, '0');
                const year = jsDate.getFullYear();
                return `${day}/${month}/${year}`;
            }
          },
          generateTable: async function(data) {
            const progressBar = document.getElementById('progress-bar');
            const progressNum = document.getElementById('progress-num');
            console.log("Generando tablita");
            let tableHtml = '<thead class="thead"><tr>';
            const headerMappings = {
                'ARTICULO': 'Clave SMN',
                'CLAVE': 'Clave SMN',
                'DESCRIPCION': 'Descripción',
                '%': 'Desc.(%)',
                'DESDE': 'Fecha inicial',
                'HASTA': 'Fecha final',
            };
            const arrayHead = ['Clave SS','Clave SMN','Descripción','Costo Unidad','Costo SMN','Costo SS','Porcent.(%)','Desc.(%)','Fecha inicial','Fecha final','Aut.'];
            var headers;
            if (data.length > 0) {
                headers = data[0];
                for (const enacbezado of arrayHead) {
                    if(enacbezado=="Aut.")
                        tableHtml += `<th class="now-wrap-th text-center" scope="col">${enacbezado}</th>`;
                    else
                        tableHtml += `<th class="now-wrap-th text-center" scope="col">${enacbezado}</th>`;
                }
                tableHtml += '</tr></thead>';
            }
        
            tableHtml += '<tbody>';
            for (let i = 1; i < data.length; i++) {//Pasar por cada fila
                const row = data[i];
                var CostoSMN;
        
                // Calcula el progreso en porcentaje
                const progress = (i / (data.length - 1)) * 100;
                progressBar.value = progress;
                progressNum.textContent = progress.toFixed(2)+"%";
                await app.getDatosSS(row[0]).then(datos => {
                    if(datos!=null){
                        tableHtml += '<tr class="table-totals">';
                        let columnIndex = 0;
                        var precioIndividual;
                        for (let j = 0; j < arrayHead.length; j++) {//pasar por cada Columna
                            if (headers[j] in headerMappings) {
                                let cell = row[j];
                                if (headers[j] === 'DESDE' || headers[j] === 'HASTA') {
                                    cell = app.fechaExcelAFormatoJS(cell);
                                }
                                if(columnIndex==0){
                                    tableHtml += `<td class="font-size-lg text-center font-weight-boldest now-wrap=th p-0">${datos.ClaveSS}</td>`;
                                    columnIndex++;
                                }
                                if(columnIndex!=8){
                                    if (cell == null || cell === 0){
                                        tableHtml += `<td class="font-size-lg text-center font-weight-boldest now-wrap=th p-0">-</td>`;
                                        columnIndex++;
                                    }
                                    else{
                                        tableHtml += `<td class="font-size-lg text-center font-weight-boldest now-wrap=th p-0">${cell}</td>`;
                                        columnIndex++;
                                    }
                                }
                                else
                                    columnIndex++;
                                if(columnIndex==3){
                                    tableHtml += `<td class="font-size-lg text-center font-weight-boldest now-wrap=th p-0">${row[7]}</td>`;
                                    if(row[4]!="PIEZA"){
                                        if(row[4]=="CAJA 6" || row[4]=="PAQUETE 6"){
                                            precioIndividual=(row[7]/6).toFixed(2);
                                        }
                                        if(row[4]=="CAJA 10"|| row[4]=="PAQUETE 10"){
                                            precioIndividual=(row[7]/10).toFixed(2);
                                        }
                                        if(row[4]=="CAJA 12" || row[4]=="PAQUETE 12"){
                                            precioIndividual=(row[7]/12).toFixed(2);
                                        }
                                        if(row[4]=="CAJA 20"|| row[4]=="PAQUETE 20"){
                                            precioIndividual=(row[7]/20).toFixed(2);
                                        }
                                        if(row[4]=="CAJA 30"|| row[4]=="PAQUETE 30"){
                                            precioIndividual=(row[7]/30).toFixed(2);
                                        }
                                        if(row[4]=="CAJA 50" || row[4]=="PAQUETE 50"){
                                            precioIndividual=(row[7]/50).toFixed(2);
                                        }
                                        CostoSMN=precioIndividual;
                                        tableHtml += `<td class="font-size-lg text-center font-weight-boldest now-wrap=th p-0">${precioIndividual}</td>`;
                                    }else{
                                        CostoSMN = row[7];
                                        tableHtml += `<td class="font-size-lg text-center font-weight-boldest now-wrap=th p-0">${row[7]}</td>`;
                                    }
                                    tableHtml += `<td class="font-size-lg text-center font-weight-boldest now-wrap=th p-0">${datos.CostoSS}</td>`;
                                    columnIndex++;
                                    var porcent = ((CostoSMN - datos.CostoSS) * 100 / datos.CostoSS).toFixed(2);
                                    tableHtml += `<td class="font-size-lg text-center font-weight-boldest now-wrap=th p-0">${porcent+"%"}</td>`;
                                    columnIndex++;
                                }
                                if(columnIndex==8){
                                    tableHtml += '<td class="font-size-lg text-center font-weight-boldest now-wrap=th p-0"><input type="checkbox" class="checkboxatm" name="atm"></td>';
                                }
                            }
                        }
                        tableHtml += '</tr>';
                    }else{
                        tableHtml += '<tr class="table-totals">';
                        let columnIndex = 0;
                        for (let j = 0; j < arrayHead.length; j++){
                            if (headers[j] in headerMappings){
                                let cell = row[j];
                                if (headers[j] === 'DESDE' || headers[j] === 'HASTA') {
                                    cell = "-";
                                }
                                if(columnIndex==0){
                                    tableHtml += `<td class="font-size-lg text-center font-weight-boldest now-wrap=th p-0">-</td>`;
                                    columnIndex++;
                                }
                                if(columnIndex!=8){
                                    if (cell == null || cell === 0){
                                        tableHtml += `<td class="font-size-lg text-center font-weight-boldest now-wrap=th p-0">-</td>`;
                                        columnIndex++;
                                    }else{
                                        tableHtml += `<td class="font-size-lg text-center font-weight-boldest now-wrap=th p-0">${cell}</td>`;
                                        columnIndex++;
                                    }
                                }
                                else
                                    columnIndex++;
                                if(columnIndex==3){
                                    tableHtml += `<td class="font-size-lg text-center font-weight-boldest now-wrap=th p-0">${row[7]}</td>`;
                                    tableHtml += `<td class="font-size-lg text-center font-weight-boldest now-wrap=th p-0">-</td>`;
                                    tableHtml += `<td class="font-size-lg text-center font-weight-boldest now-wrap=th p-0">-</td>`;
                                    tableHtml += `<td class="font-size-lg text-center font-weight-boldest now-wrap=th p-0">-</td>`;
                                    columnIndex++;
                                }
                                if(columnIndex==7){
                                    tableHtml += '<td class="font-size-lg text-center font-weight-boldest now-wrap=th p-0"><input type="checkbox" name="atm"></td>';
                                }
                            }
                        }
                        tableHtml += '</tr>';
                    }
                    console.log("fila nueva");
                }).catch(error => {
                    //console.error("Ocurrió un error al recuperar los datos:", error);
                });
            }
            tableHtml += '</tbody>';
            return tableHtml;
        },
        handleFile:async function() {
            console.log("Importando tabla");
            const fileInput = document.getElementById('xlsFileInput');
            const file = fileInput.files[0];
          
            if (file) {
              const reader = new FileReader();
          
              reader.onload = async function (e) {
                try {
                    app.showProgressBar();
                const data = e.target.result;
                const workbook = XLSX.read(data, { type: 'binary' });
                const sheetName = workbook.SheetNames[0];
                const sheet = workbook.Sheets[sheetName];
                const tableData = XLSX.utils.sheet_to_json(sheet, { header: 1 });

                segundaCelda = tableData[0][1];
                var title;
                if(!segundaCelda){
                    title = tableData.length > 0 ? tableData[0][0] : null;
                    tableData.shift();
                }
                console.log("Titulo: "+title);
                document.getElementById('tituloTabla').textContent = title;
                const table = await app.generateTable(tableData);
                const dataTable = document.getElementById('dataTable');
                dataTable.innerHTML = table;
                
                document.getElementById('contenidoNoOculto').style.display = 'none';
                document.getElementById('contenidoOculto').style.display = 'block';
                app.hideProgressBar();
            } catch (error) {
                app.hideProgressBar();
                console.error("Error al procesar el archivo:", error);
            }
              };
          
              reader.readAsBinaryString(file);
            }
        },

        getDatosSS: async function(ClaveSMN){
            try {
                const response = await axios.get(`${GLOBAL_APISERVER}/private/supersoya/costos_masivos/detalles_costo_actual/?ClaveSMN=${ClaveSMN}`);
                const ClaveSS = parseInt(response.data.data.ClaveSS, 10);
                if (!isNaN(ClaveSS)) {
                    const datosSS={
                        "ClaveSMN" : ClaveSMN,
                        "ClaveSS" : ClaveSS,
                        "CostoSS" : parseFloat(response.data.data.CostoSS, 10),
                    }
                    return datosSS;
                }
            } catch (error) {
                throw error;  // Lanza el error para que pueda ser manejado en el código que llama a esta función
            }
        },
        filtrarTabla: async function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            try{
                const { selectedOption1, selectedOption2 } = this;
                const rows = Array.from(document.querySelectorAll('#dataTable tr')).slice(1);
                rows.forEach(row => {
                    const cells = row.querySelectorAll('td');
                    const porcentaje = parseFloat(cells[6].innerText);
                    const claveSS = cells[0].innerText;
                    const incremento = porcentaje > 0;
                    const decremento = porcentaje < 0;
                    const conClaveSS = claveSS !== '-';
                    const sinClaveSS = claveSS === '-';
                
                    let displayRow = false;
                    if (selectedOption1 === 'Todo' && selectedOption2 === 'Todo') {
                        displayRow = true;
                    } else if (selectedOption1 === 'Incremento' && (selectedOption2 === 'Todo')) {
                        displayRow = incremento;
                    } else if (selectedOption1 === 'Decremento' && (selectedOption2 === 'Todo')) {
                        displayRow = decremento;
                    } else if (selectedOption1 === 'Todo' && (selectedOption2 === 'conClaveSS')) {
                        displayRow = conClaveSS;
                    } else if (selectedOption1 === 'Incremento' && (selectedOption2 === 'conClaveSS')) {
                        displayRow = incremento && conClaveSS;
                    } else if (selectedOption1 === 'Decremento' && (selectedOption2 === 'conClaveSS')) {
                        displayRow = decremento && conClaveSS;
                    } else if (selectedOption1 === 'Todo' && (selectedOption2 === 'sinClaveSS')) {
                        displayRow = sinClaveSS;
                    } else if (selectedOption1 === 'whitout') {
                        displayRow = porcentaje === 0;
                    }
                
                    row.style.display = displayRow ? 'table-row' : 'none';
                });
                
                var checkboxes = document.querySelectorAll(".checkboxatm");
                checkboxes.forEach(checkbox => checkbox.checked = false);
                KTApp.unblockPage();
            } catch (error) {
                KTApp.unblockPage();
                console.error("Error al moemento de filtrar informacion:", error);
            }
        },
        selectCheck: function(){
            var checkboxes = document.querySelectorAll(".checkboxatm");
            var selected = Array.from(checkboxes).filter(checkbox => checkbox.checked).length;
            var unselected = checkboxes.length - selected;
            checkboxes.forEach(checkbox => checkbox.checked = selected <= unselected);
        },
        actualizarDatos: async function() {
            const {selectedOption1} = this;
            const rows = Array.from(document.querySelectorAll('#dataTable tr')).slice(1);
            if (this.cambiosDecremento === false && selectedOption1 === 'Decremento' || this.cambiosIncremento === false && selectedOption1 === 'Incremento') {
                rows.forEach(async row => { // Marcar la función forEach como async
                    this.datosNuevos = {};
                    const cells = row.querySelectorAll('td');
                    const checkbox = row.querySelector('input[type="checkbox"].checkboxatm[name="atm"]');
                    const porcent = parseFloat(cells[6].innerText);
                    if(checkbox &&(row.style.display ==='table-row')){
                        if (checkbox.checked) {
                            if(porcent===0)
                                Swal.fire("¡Warning!", "Los datos son iguales, no se pueden modificar", "error");
                            else{
                                const claveSS = parseFloat(cells[0].innerText);
                                const costoSMN = parseFloat(cells[4].innerText);
                                this.datosNuevos.iclave = claveSS;
                                this.datosNuevos.icosto = costoSMN;
                                this.datosNuevos.iventa = costoSMN;
                                try {
                                    if(this.cambiosIncremento === false && selectedOption1 === 'Incremento'){
                                        const response = await axios.put(GLOBAL_APISERVER + '/private/supersoya/costos_masivos/actualizar_precios/', this.datosNuevos);
                                        if (response.data.response === "success") {
                                            Swal.fire("¡Excelente!", "Los datos se han insertado correctamente", "success");
                                            this.cambiosIncremento = true;
                                        } else {
                                            toastr.error(response.data.message);
                                        }
                                    }else if(this.cambiosDecremento === false && selectedOption1 === 'Decremento'){
                                        const response = await axios.put(GLOBAL_APISERVER + '/private/supersoya/costos_masivos/actualizar_precios/', this.datosNuevos);
                                        if (response.data.response === "success") {
                                            Swal.fire("¡Excelente!", "Los datos se han insertado correctamente", "success");
                                            this.cambiosDecremento = true;
                                        } else {
                                            toastr.error(response.data.message);
                                        }
                                    }
                                } catch (error) {
                                    console.error(error);
                                }
                            }
                        }
                    }
                });
            }else
            if(this.cambiosIncremento === true && selectedOption1 === 'Incremento')
                Swal.fire("¡Warning!", "Ya se han hecho los cambios de incremento", "warning");
            else if(this.cambiosDecremento === true && selectedOption1 === 'Decremento')
                Swal.fire("¡Warning!", "Ya se han hecho los cambios de decremento", "warning");
        },
        generarPDF:function () {
            // Obtener la fecha actual
            const today = new Date();
            const day = today.getDate().toString().padStart(2, '0');
            const month = (today.getMonth() + 1).toString().padStart(2, '0');
            const year = today.getFullYear();
            const fechaHoy = `${day}/${month}/${year}`;
            console.log(fechaHoy);


            const { selectedOption1, selectedOption2 } = this;
            const rows = Array.from(document.querySelectorAll('#dataTable tr')).slice(1);
        
            const data = [];
            rows.forEach(row => {
                const cells = row.querySelectorAll('td');
                const porcentaje = parseFloat(cells[6].innerText);
                const claveSS = cells[0].innerText;
                const incremento = porcentaje > 0;
                const decremento = porcentaje < 0;
                const conClaveSS = claveSS !== '-';
                const sinClaveSS = claveSS === '-';
        
                /*let displayRow = false;
                if (selectedOption1 === 'Todo' && selectedOption2 === 'Todo') {
                    displayRow = true;
                } else if (selectedOption1 === 'Incremento' && (selectedOption2 === 'Todo')) {
                    displayRow = incremento;
                } else if (selectedOption1 === 'Decremento' && (selectedOption2 === 'Todo')) {
                    displayRow = decremento;
                } else if (selectedOption1 === 'Todo' && (selectedOption2 === 'conClaveSS')) {
                    displayRow = conClaveSS;
                } else if (selectedOption1 === 'Incremento' && (selectedOption2 === 'conClaveSS')) {
                    displayRow = incremento && conClaveSS;
                } else if (selectedOption1 === 'Decremento' && (selectedOption2 === 'conClaveSS')) {
                    displayRow = decremento && conClaveSS;
                } else if (selectedOption1 === 'Todo' && (selectedOption2 === 'sinClaveSS')) {
                    displayRow = sinClaveSS;
                } else if (selectedOption1 === 'whitout') {
                    displayRow = porcentaje === 0;
                }
        
                if (displayRow) {*/
                    if (row.style.display === 'table-row') {
                        //Si el PDF no imprime como el cliente quiere, comentar el if de arriba y descomentar el código de arriba.
                        data.push([cells[0].innerText, cells[1].innerText, cells[2].innerText, cells[3].innerText, cells[4].innerText, cells[5].innerText, cells[6].innerText, cells[7].innerText, cells[8].innerText, cells[9].innerText, cells[10].innerText]);
                    }
            });
            var tituloLista = document.getElementById('tituloTabla').textContent;
            const docDefinition = {
                content: [
                    { text: 'Clave: '+selectedOption2+'\nMoneda: MN\nTipo: '+selectedOption1+'\nFecha: '+fechaHoy, style: 'header' },
                    {
                        table: {
                            headerRows: 1,
                            widths: ['auto', 'auto', 'auto', 'auto', 'auto', 'auto', 'auto', 'auto', 'auto', 'auto', 'auto'],
                            body: [
                                ['Clave SS', 'Clave SMN', 'Descripción', 'Costo Unidad', 'Costo SMN', 'Costo SS', 'Porcent.(%)', 'Desc.(%)', 'Fecha Inicial', 'Fecha Final', 'Aut.'],
                                ...data
                            ]
                        }, style: 'tableContent'
                    }
                ],
                styles: {
                    header: {
                        fontSize: 10,
                        bold: true
                    },
                    tableContent: {
                        fontSize: 9,
                    }
                },
                pageOrientation: 'landscape',
            };
        
            pdfMake.createPdf(docDefinition).download('Tabla de '+selectedOption1+' para '+tituloLista+' '+fechaHoy+'.pdf');
        },
        showProgressBar: function () {
            const progressContainer = document.getElementById('progress-container');
            progressContainer.style.display = 'flex';
          },
          
          hideProgressBar: function () {
            const progressContainer = document.getElementById('progress-container');
            progressContainer.style.display = 'none';
          }
        
    },
    filters: {
    }
});