<?php namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\Config\Services;

class LanguageController extends BaseController
{
    /**
     * Cambia el idioma de la aplicación y redirige al usuario a la página anterior.
     * @param string $languageCode
     */
    public function setLanguage($languageCode = 'es')
    {
        // 1. Obtener la sesión
        $session = Services::session();

        // 2. Establecer el idioma seleccionado en la sesión
        $session->set('locale', $languageCode);

        // 3. Obtener la URL anterior para redirección
        // Si no hay referrer (ej. primer acceso), redirige al dashboard o al home
        $targetURL = previous_url() ?? base_url('dashboard');

        // 4. Redirigir al usuario de vuelta a donde estaba
        return redirect()->to($targetURL);
    }
}
