<?php
/*
 * @version    0.1.0
 * @package    DataFlow Pro
 * @author     Nasim Kajal <nasimkajal@gmail.com>
 * @copyright  2026 Nasim Kajal
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 */

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Database;
use App\Repositories\TenantRepository;

final class AuthController extends Controller
{
    public function loginForm(): void
    {
        if (Auth::check()) $this->redirect('/dashboard');
        
		$this->view('auth/login', ['error' => null]);
    }

    public function login(): void
    {
        if (!Csrf::validate($_POST['_csrf'] ?? null))
		{
            http_response_code(419);
            exit('Invalid security token.');
        }
		
        $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
        $password = $_POST['password'] ?? '';
        
		if (!$email || $password === '')
		{
            $this->view('auth/login', ['error' => 'Enter a valid email and password.']);
            
			return;
        }

        $repo = new TenantRepository(new Database());
        $membership = $repo->findActiveMembership($email);
        
		if (!$membership || !password_verify($password, $membership['password_hash']))
		{
            $this->view('auth/login', ['error' => 'The supplied credentials could not be verified.']);
            
			return;
        }

        Auth::login($membership, (int) $membership['tenant_id']);
        
		$this->redirect('/dashboard');
    }

    public function logout(): void
    {
        if (!Csrf::validate($_POST['_csrf'] ?? null))
		{
            http_response_code(419);
            exit('Invalid security token.');
        }
		
        Auth::logout();
        
		$this->redirect('/login');
    }
}
