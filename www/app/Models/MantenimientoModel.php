<?php 

namespace App\Models;

use CodeIgniter\Model;
class MantenimientoModel extends Model
{

    protected $db_maestros;

    public function __construct()
    {
        parent::__construct();
        
        $this->db_maestros = \Config\Database::connect('maestros');
    }
   
 
    /**
     * Funcion inserta auditoria couchDB
     * stdClass Object (
         **                    @param usuario           =>  "11111111",
         **                    @param accion            =>  "",
         **                    @param registroid        =>  "100"
         **               )
     */
   public function auditoria($dato = null)
{
    $ejecuta = $_SERVER['REQUEST_URI'];
    $last_page = empty($_SERVER['HTTP_REFERER']) ? 'Desconocido' : $_SERVER['HTTP_REFERER'];
    $user_agent = $_SERVER['HTTP_USER_AGENT'];

    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip_address = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip_address = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        $ip_address = $_SERVER['REMOTE_ADDR'];
    }

    $audit = [
        'ip'       => $ip_address,
        'usuario'  => $dato['usuario'] ?? 'N/A',
        'fecha'    => date("Y-m-d H:i:s"),
        'browser'  => $user_agent,
        'ejecuta'  => $ejecuta,
        'pagina'   => $last_page,
        'accion'   => $dato['accion'] ?? '',
        'id'       => isset($dato['registroid']) ? $dato['registroid'] * 1 : 0,
        'app'      => 'CANCER'
    ];

    log_message('info', '[AUDITORIA] ' . json_encode($audit));

    return true;
}

    /**
     * Funcion que obtiene el Nombre de la Diresa
     * @param $subregion
     */
    public function getDiresa($subregion = null)
    { 
        $builder = $this->db_maestros->table('diresas');
        $where = array("codigo"=>$subregion);
        $query = $builder->getWhere($where);
        return $query->getResult();
    }

    /**
     * Funcion que obtiene el nombre de la Red
     * @param $subregion 
     * @param $red
     */
    public function getRed($subregion = null, $red = null)
    {
        $builder = $this->db_maestros->table('redes');
        $where = array("subregion"=>$subregion, "codigo"=>$red);
        $query = $builder->getWhere($where);
        return $query->getResult();

    }

    /**
     * Funcion obtiene el nombre de la Microred
     * @param $subregion
     * @param $red
     * @param $microred
     */
    public function getMicrored($subregion = null, $red = null, $microred = null)
    {
        $builder = $this->db_maestros->table('microred');
        $where = array("subregion"=>$subregion, "red"=>$red, "codigo"=>$microred);
        $query = $builder->getWhere($where);
        return $query->getResult();
    }

    /**
     * Funcion que obtiene el nombre del Establecimiento
     * @param $cod_est
     */
    public function getRenace($cod_est = null)
    {
        $builder = $this->db_maestros->table('renace');
        $where = array("cod_est"=>$cod_est);
        $query = $builder->getWhere($where);
        return $query->getResult();
    }

    /**
     * Funcion que obtiene el nombre de la Institución
     * @param $cod_insti
     */
    function getInstitucion($cod_insti = null)
    {
        $builder = $this->db_maestros->table('institucion');
        $where = array("codigo"=>$cod_insti, "estado"=>"1");
        $query = $builder->getWhere($where);
        return $query->getResult();
    }
 }