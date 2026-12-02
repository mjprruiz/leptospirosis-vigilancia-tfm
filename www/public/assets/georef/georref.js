var GEORREF = function() {   

    // ATRIBUTOS
    this.latitude   = 0;
    this.longitude  = 0;
    this.mapa       = null;
    this.config     = null;
    this.idLatitud  = "";
    this.idLongitud = "";
    this.cantidad   = 0;
    
    this.pais       = "";
    this.departamento       = "";
    this.provincia          = "";
    this.distrito           = "";
    
    this.tipovia            = "";
    this.via                = "";
    this.numero             = "";
    
    this.tipoagru           = "";
    this.nombreagru         = "";
    
    this.multiple           = [];
    
    this.keygmap             = "AIzaSyAW4jzNGpVDNAU4f6BhTmfW25GRGL-EIwk";
    

    return {

        init: function () {     
        },

        // GET Y SET
        
        get_keygmap : function () {
            return keygmap;
        },
        set_keygmap: function (e_keygmap) {
            keygmap = e_keygmap;
        },
        
        get_latitude : function () {
            return latitude;
        },
        set_latitude: function (e_latitude) {
            latitude = e_latitude;
        },

        get_longitude : function () {
            return longitude;
        },
        set_longitude: function (e_longitude) {
            longitude = e_longitude;
        },

        get_mapa : function () {
            return mapa;
        },
        set_mapa: function (e_mapa) {
            mapa = e_mapa;
        },

        get_config : function () {
            return config;
        },
        set_config: function (e_config) {
            config = e_config;
        },
        
        get_idLatitud: function () {
            return idLatitud;
        },
        set_idLatitud: function (e_idLatitud) {
            idLatitud = e_idLatitud;
        },
        
        get_idLongitud: function () {
            return idLongitud;
        },
        set_idLongitud: function (e_idLongitud) {
            idLongitud = e_idLongitud;
        },
        
        get_cantidad: function () {
            return cantidad;
        },
        set_cantidad: function (e_cantidad) {
            cantidad = e_cantidad;
        },
        
        get_tipovia: function () {
            return tipovia;
        },
        set_tipovia: function (e_tipovia) {
            tipovia = e_tipovia;
        },
        
        get_via: function () {
            return via;
        },
        set_via: function (e_via) {
            via = e_via;
        },
        
        get_numero: function () {
            return numero;
        },
        set_numero: function (e_numero) {
            numero = e_numero;
        },
        
        get_pais: function () {
            return pais;
        },
        set_pais: function (e_pais) {
            pais = e_pais;
        },
        
        get_departamento: function () {
            return departamento;
        },
        set_departamento: function (e_departamento) {
            departamento = e_departamento;
        },  
        
        get_provincia: function () {
            return provincia;
        },
        set_provincia: function (e_provincia) {
            provincia = e_provincia;
        },  
        
        get_distrito: function () {
            return distrito;
        },
        set_distrito: function (e_distrito) {
            distrito = e_distrito;
        },  
        
        get_tipoagru: function () {
            return tipoagru;
        },
        set_tipoagru: function (e_tipoagru) {
            tipoagru = e_tipoagru;
        },  
        
        get_nombreagru: function () {
            return nombreagru;
        },
        set_nombreagru: function (e_nombreagru) {
            nombreagru = e_nombreagru;
        },  
        
        get_multiple: function () {
            return multiple;
        },
        
        set_multiple : function(e_multiple){
            multiple = e_multiple; 
        },
        
        clear_multiple : function(){
            multiple = []; 
        },
        
        set_multipleConcat: function (e_multiple) {
            multiple = multiple.concat(e_multiple); 
        }, 
        
        enviarDirecciongooglemap : function(direcc){
//             let url = "https://maps.googleapis.com/maps/api/geocode/json?address=1600+Amphitheatre+Parkway,+Mountain+View,+CA&key=AIzaSyAW4jzNGpVDNAU4f6BhTmfW25GRGL-EIwk";
             let url = "https://maps.googleapis.com/maps/api/geocode/json?address="+direcc+"&key="+GEORREF.get_keygmap();
           
            let objConexion = new XMLHttpRequest();
                objConexion.onreadystatechange = function ()
                {
                    if (this.readyState == 4 && this.status == 200)
                    {
                        let direcciones = JSON.parse(this.responseText);
                        let cantidad = direcciones.results.length;
                        console.log(direcciones.results.length);
                        GEORREF.listarDireccionesgooglemap(direcciones.results,cantidad);
//                        console.log(direcciones.results[0]["formatted_address"]);
//                        console.log(direcciones.results[0]["geometry"]["location"]["lat"]);
//                        console.log(direcciones.results[0]["geometry"]["location"]["lng"]);
                    }
                    
                };
                objConexion.open("GET", url, false);
                objConexion.send(); 
        },
        
        listarDireccionesgooglemap: function (direcciones,cantidad) { // Nota: Función que muestra la relación de direcciones posibles

            let html = "";
                html += "<thead>";
                html += "<tr>";
                html += "<th style='width:70%' ></th>";
                html += "<th style='text-align: center; width:30% '  ></th>";
                html += "</tr>";
                html += "</thead>";
            let i;
            if (cantidad > 0)
            {
                GEORREF.set_cantidad(cantidad);
                
                html += "<tbody>";
                for (i = 0; i < cantidad; i++)
                {
                    
                    let direccion = direcciones[i]["formatted_address"];
                     let lat  = direcciones[i]["geometry"]["location"]["lat"];
                     let lon  = direcciones[i]["geometry"]["location"]["lng"];
                    
                    if(i==0){
                        html += "<tr>";
                        html += "<td style='width:70%'>" + direccion + " </td> <td style='text-align: center; width:30% ' > <input class=' obtenerLatLon' type='radio' lat=" + lat + " lon=" + lon + " name='r_direcciones'   value=''  checked  >    </td>";
                        html += "</tr>";   
                        
                    
                        let long = lon;
                        GEORREF.set_latitude(lat);
                        GEORREF.set_longitude(long);
                        GEORREF.asignarlbl();
                        GEORREF.cargarMapa();  
                        
                    }else{
                        html += "<tr>";
                        html += "<td style='width:70%'>" + direccion + " </td> <td style='text-align: center; width:30% ' > <input class=' obtenerLatLon' type='radio' lat=" + lat + " lon=" + lon + " name='r_direcciones'   value=''    >    </td>";
                        html += "</tr>";   
                    }     
                    
                   
                }
                 html += "</tbody>";
                document.getElementById("listDirecciones_latlon").innerHTML       = html;
                let objDireccion = document.getElementsByClassName("obtenerLatLon");
                for (let i = 0; i < objDireccion.length; i++) {
                    
                    objDireccion.item(i).addEventListener('click', function (e) { // Nota: Evento que me permite almacenar la laitud y longitud
                        let lat =  this.getAttribute("lat");
                        let long = this.getAttribute("lon");
                        GEORREF.set_latitude(lat);
                        GEORREF.set_longitude(long);
                        GEORREF.asignarlbl();
                        GEORREF.cargarMapa();
                    });
                    
                }
                
                 GEORREF.verModal();
            } 
            else
            {
                 document.getElementById("listDirecciones_latlon").innerHTML       = "Dirección no encontrada";
                 GEORREF.verModal();
                 GEORREF.set_cantidad(0);
            }
           
        },
        
        
        enviarDireccionesMul : function(direcciones){  // Nota: Funcion que envía la dirección a buscar.
    
            GEORREF.clear_multiple();  
            $("#p_direccionabuscar").html("");
            
            let cant  = direcciones.length;
            let html  = "";
            
            for(let i=0; i<cant; i++){
                
                html += direcciones[i] + "<br>";
                
                let url = "https://nominatim.openstreetmap.org/search?format=json&limit=3&q=" + direcciones[i];
                let objConexion = new XMLHttpRequest();
                    objConexion.onreadystatechange = function ()
                    {
                        if (this.readyState == 4 && this.status == 200)
                        {
                            let direcciones = JSON.parse(this.responseText);
//                            GEORREF.listarDirecciones(direcciones);
                            GEORREF.set_multipleConcat(direcciones);
                        }

                    };
                    objConexion.open("GET", url, false);
                    objConexion.send();
                
                
            }
            $("#p_direccionabuscar").html(html);
            
            console.log(GEORREF.get_multiple());
            GEORREF.listarDirecciones(GEORREF.get_multiple());
                
        },
        
        
        enviarDireccionesMulLatlog : function(direcciones){  // Nota: Funcion que envía la dirección a buscar.
    
            GEORREF.clear_multiple();  
            $("#p_direccionabuscar").html("");
            
            let cant  = direcciones.length;
            let html  = "";
            
            for(let i=0; i<cant; i++){
                
                html += direcciones[i] + "<br>";
                
                let url = "https://nominatim.openstreetmap.org/search?format=json&limit=3&q=" + direcciones[i];
                let objConexion = new XMLHttpRequest();
                    objConexion.onreadystatechange = function ()
                    {
                        if (this.readyState == 4 && this.status == 200)
                        {
                            let direcciones = JSON.parse(this.responseText);
//                            GEORREF.listarDirecciones(direcciones);
                            GEORREF.set_multipleConcat(direcciones);
                        }

                    };
                    objConexion.open("GET", url, false);
                    objConexion.send();
                
                
            }
            $("#p_direccionabuscar").html(html);
            
            console.log(GEORREF.get_multiple());
            GEORREF.listarDireccionesLatLog(GEORREF.get_multiple());
                
        },
        
        enviarDireccion : function(direccion){  // Nota: Funcion que envía la dirección a buscar.
            let url = "https://nominatim.openstreetmap.org/search?format=json&limit=3&q=" + direccion;
            let objConexion = new XMLHttpRequest();
                objConexion.onreadystatechange = function ()
                {
                    if (this.readyState == 4 && this.status == 200)
                    {
                        let direcciones = JSON.parse(this.responseText);
                        GEORREF.listarDirecciones(direcciones);
                  
                    }
                    
                };
                objConexion.open("GET", url, false);
                objConexion.send();
                
                
        },
        
        enviarDireccionLatLog : function(direccion){  // Nota: Funcion que envía la dirección a buscar.
            let url = "https://nominatim.openstreetmap.org/search?format=json&limit=3&q=" + direccion;
            let objConexion = new XMLHttpRequest();
                objConexion.onreadystatechange = function ()
                {
                    if (this.readyState == 4 && this.status == 200)
                    {
                        let direcciones = JSON.parse(this.responseText);
                        GEORREF.listarDireccionesLatLog(direcciones);
                  
                    }
                    
                
                };
                objConexion.open("GET", url, false);
                objConexion.send();
                
                
        },
        
        listarDirecciones: function (direcciones) { // Nota: Función que muestra la relación de direcciones posibles
          
            let html = "";
                html += "<thead>";
                html += "<tr>";
                html += "<th style='width:70%' ></th>";
                html += "<th style='text-align: center; width:30% '  ></th>";
                html += "</tr>";
                html += "</thead>";
            let i;
            if (direcciones.length > 0)
            {
                GEORREF.set_cantidad(direcciones.length);
                
                html += "<tbody>";
                for (i = 0; i < direcciones.length; i++)
                {
                    
                    if(i==0){
                        html += "<tr>";
                        html += "<td style='width:70%'>" + direcciones[i].display_name + " </td> <td style='text-align: center; width:30% ' > <input class=' obtenerLatLon' type='radio' lat=" + direcciones[i].lat + " lon=" + direcciones[i].lon + " name='r_direcciones'   value=''  checked  >    </td>";
                        html += "</tr>";   
                        
                        let lat =  direcciones[i]["lat"];
                        let long = direcciones[i]["lon"];
                        GEORREF.set_latitude(lat);
                        GEORREF.set_longitude(long);
                        GEORREF.asignarlbl();
                        GEORREF.cargarMapa();  
                        
                    }else{
                        html += "<tr>";
                        html += "<td style='width:70%'>" + direcciones[i].display_name + " </td> <td style='text-align: center; width:30% ' > <input class=' obtenerLatLon' type='radio' lat=" + direcciones[i].lat + " lon=" + direcciones[i].lon + " name='r_direcciones'   value=''    >    </td>";
                        html += "</tr>";   
                    }     
                    
                   
                }
                 html += "</tbody>";
                document.getElementById("listDirecciones_latlon").innerHTML       = html;
                let objDireccion = document.getElementsByClassName("obtenerLatLon");
                for (let i = 0; i < objDireccion.length; i++) {
                    
                    objDireccion.item(i).addEventListener('click', function (e) { // Nota: Evento que me permite almacenar la laitud y longitud
                        let lat =  this.getAttribute("lat");
                        let long = this.getAttribute("lon");
                        GEORREF.set_latitude(lat);
                        GEORREF.set_longitude(long);
                        GEORREF.asignarlbl();
                        GEORREF.cargarMapa();
                    });
                    
                }
                
                 GEORREF.verModal();
            } 
            else
            {
                 document.getElementById("listDirecciones_latlon").innerHTML       = "Dirección no encontrada";
                 GEORREF.verModal();
                 GEORREF.set_cantidad(0);
            }
           
        },
        
        
        listarDireccionesLatLog : function (direcciones) { // Nota: Función que muestra la relación de direcciones posibles
          
            let html = "";
                html += "<thead>";
                html += "<tr>";
                html += "<th style='width:70%' ></th>";
                html += "<th style='text-align: center; width:30% '  ></th>";
                html += "</tr>";
                html += "</thead>";
            let i;
            if (direcciones.length > 0)
            {
                GEORREF.set_cantidad(direcciones.length);

                html += "<tbody>";
                for (i = 0; i < direcciones.length; i++)
                {
                        html += "<tr>";
                        html += "<td style='width:70%'>" + direcciones[i].display_name + " </td> <td style='text-align: center; width:30% ' > <input class=' obtenerLatLon' type='radio' lat=" + direcciones[i].lat + " lon=" + direcciones[i].lon + " name='r_direcciones'   value=''    >    </td>";
                        html += "</tr>";   
                }
                 html += "</tbody>";
                document.getElementById("listDirecciones_latlon").innerHTML       = html;
                
                
                let get_latitude = GEORREF.get_latitude();
                let get_longitude = GEORREF.get_longitude();
                GEORREF.set_latitude(get_latitude);
                GEORREF.set_longitude(get_longitude);
                GEORREF.asignarlbl();
                GEORREF.cargarMapa();

                let objDireccion = document.getElementsByClassName("obtenerLatLon");
                for (let i = 0; i < objDireccion.length; i++) {
                    
                    objDireccion.item(i).addEventListener('click', function (e) { // Nota: Evento que me permite almacenar la laitud y longitud
                        let lat =  this.getAttribute("lat");
                        let long = this.getAttribute("lon");
                        GEORREF.set_latitude(lat);
                        GEORREF.set_longitude(long);
                        GEORREF.asignarlbl();
                        GEORREF.cargarMapa();
                    });
                    
                }
                
                 GEORREF.verModal();
            } 
            else
            {
                 document.getElementById("listDirecciones_latlon").innerHTML       = "Dirección no encontrada";
                 GEORREF.verModal();
                 GEORREF.set_cantidad(0);
            }
           
        },
        
        
        asignarlbl : function (){
                 document.getElementById("span_latitud_dir_latlog").innerHTML  = GEORREF.get_latitude();
                 document.getElementById("span_longitud_dir_latlog").innerHTML = GEORREF.get_longitude(); 
        },
        
        limpiarlbl : function(){
                 document.getElementById("span_latitud_dir_latlog").innerHTML  = "##############";
                 document.getElementById("span_longitud_dir_latlog").innerHTML = "##############"; 
        },
        
        
        cargarMapa :function(){   
                if(GEORREF.get_mapa() == null){
                       GEORREF.crearMapa();    
                }else{
                       GEORREF.limpiarMapa();
                       GEORREF.crearMapa();         
                }   
        },
        
        limpiarMapa :  function (){
               let mapp = GEORREF.get_mapa();
                           mapp.off();
                           mapp.remove();
        },
        
        crearMapa: function () {
            let options = {
                center: [GEORREF.get_latitude(), GEORREF.get_longitude()],
                zoom: 18
            };
            let objMapa = L.map("map_dirlonglat", options);
            L.tileLayer('http://{s}.tile.osm.org/{z}/{x}/{y}.png', {attribution: 'OSM'}).addTo(objMapa);
            let marcador2 = L.marker(
                    [GEORREF.get_latitude(), GEORREF.get_longitude()],
                    {
                        title: "Coordenadas",
                        alt: "Coordenadas",
                        draggable: true
                    }
            ).addTo(objMapa).on('dragend', function () {
                let lat1 = marcador2.getLatLng().lat;
                let lon1 = marcador2.getLatLng().lng;
                objMapa.setView([lat1, lon1]);
                marcador2.bindPopup("Lat " + lat1 + "<br />Lon " + lon1).openPopup();
                GEORREF.set_latitude(lat1);
                GEORREF.set_longitude(lon1);
                GEORREF.asignarlbl();
            });
            GEORREF.set_mapa(objMapa);
        },
        
        mostrarDatos : function (){
             document.getElementById(GEORREF.get_idLatitud()).value  = GEORREF.get_latitude();
             document.getElementById(GEORREF.get_idLongitud()).value  = GEORREF.get_longitude();
        },

        verModal : function(){
               let isVisible =  "is-visible";
               document.getElementById("modDirLogLat").classList.add(isVisible);
        },
        
        cerrarModal : function(){
               let isVisible =  "is-visible";
               document.getElementById("btnmapCerrarModal").parentElement.parentElement.parentElement.classList.remove(isVisible);
        },
        
        armarDireccion_tipo_1 : function (){
                let primeraBus =  GEORREF.get_numero() +" "+ GEORREF.get_tipovia() + " " + GEORREF.get_via() + "," + GEORREF.get_distrito();
                return primeraBus;
        },
        
        armarDireccion_tipo_2 : function (){
                let pais           = GEORREF.get_pais();
                let distrito       = GEORREF.get_distrito(); 
                let provincia      = GEORREF.get_provincia(); 
                let departamento   = GEORREF.get_departamento(); 
                let primeraBus     =  distrito+", "+"provincia de "+provincia+", "+departamento+", "+pais;
                return primeraBus;
        },
        
        armarDireccion_tipo_3: function (){
                let numero         = GEORREF.get_numero();
                let tipovia        = GEORREF.get_tipovia();
                if(GEORREF.get_via() == ""){
                     let via            = "";
                }else{
                         via            = GEORREF.get_via() + ",";
                }
               
                let tipoagr        = GEORREF.get_tipoagru();
                let agrup          = GEORREF.get_nombreagru();
                let distrito       = GEORREF.get_distrito(); 
                let provincia      = GEORREF.get_provincia(); 
                let departamento   = GEORREF.get_departamento(); 
                let primeraBus     =  numero + " " + tipovia + " " + via  + tipoagr + " " + agrup + ", " + distrito + ", " + "provincia de " + provincia + ", " + departamento;
                return primeraBus;
        },
        
        armarDireccion_tipo_4 : function (){
                let primeraBus =  GEORREF.get_numero()  + " " + GEORREF.get_via() + "," + GEORREF.get_distrito();
                return primeraBus;
        },
        
        armarDireccion_tipo_5 : function(){
            //           San+Salvador+294,+Trujillo
            var tipovia    =  GEORREF.get_tipovia().trim();
            var numero     =  GEORREF.get_numero().trim();
            var via        =  GEORREF.get_via().trim();
            var distrito   =  GEORREF.get_distrito().trim();
            let tipoagr    =  GEORREF.get_tipoagru();
            let agrup      =  GEORREF.get_nombreagru();
            let direccion  =  numero + " " + tipovia + " " +via +" " + tipoagr + " " + agrup + ", "+ distrito;
            let formaDirec =  direccion.replaceAll(' ', '+');
            return formaDirec;
            
        },
        
        
        limpiarParametros : function (){
                GEORREF.set_pais("");
                GEORREF.set_departamento("");
                GEORREF.set_provincia("");
                GEORREF.set_distrito("");
                GEORREF.set_tipovia("");
                GEORREF.set_via("");
                GEORREF.set_numero("");
        },
        
        
        grabarHistorial :  function (){
            // Ejemplo implementando el metodo POST:
            async function postData(url = 'http://localhost/proyecto/Historial/insertar', data = {
                direccion : "1",
                lat : "2",
                lon : "3"
            }) {
              // Opciones por defecto estan marcadas con un *
              const response = await fetch(url, {
                method: 'POST', // *GET, POST, PUT, DELETE, etc.
                mode: 'cors', // no-cors, *cors, same-origin
                cache: 'no-cache', // *default, no-cache, reload, force-cache, only-if-cached
                credentials: 'same-origin', // include, *same-origin, omit
                headers: {
                  'Content-Type': 'application/json'
                  // 'Content-Type': 'application/x-www-form-urlencoded',
                },
                redirect: 'follow', // manual, *follow, error
                referrerPolicy: 'no-referrer', // no-referrer, *no-referrer-when-downgrade, origin, origin-when-cross-origin, same-origin, strict-origin, strict-origin-when-cross-origin, unsafe-url
                body: JSON.stringify(data) // body data type must match "Content-Type" header
              });
              return response.json(); // parses JSON response into native JavaScript objects
            }           
        }
        
        
 
        

    };

}();