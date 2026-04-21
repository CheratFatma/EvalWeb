<?php

namespace App\Controller\Admin;

use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

use EasyCorp\Bundle\EasyAdminBundle\Config\Assets;
use EasyCorp\Bundle\EasyAdminBundle\Config\UserMenu;
use Symfony\Component\Security\Core\User\UserInterface;

use Symfony\Component\Security\Core\Security;
use Symfony\Component\HttpFoundation\RequestStack;


use App\Entity\Student;
use App\Entity\Tp;
use App\Entity\UE;
use App\Entity\Result;

use App\Entity\User;

class DashboardController extends AbstractDashboardController
{
    //#[Route('/admin', name: 'admin')]
    #[Route('/admin', name: 'dashboard')]
    public function index(): Response
    {
        return parent::index();

        // Option 1. You can make your dashboard redirect to some common page of your backend
        //
        // $adminUrlGenerator = $this->container->get(AdminUrlGenerator::class);
        // return $this->redirect($adminUrlGenerator->setController(OneOfYourCrudController::class)->generateUrl());

        // Option 2. You can make your dashboard redirect to different pages depending on the user
        //
        // if ('jane' === $this->getUser()->getUsername()) {
        //     return $this->redirect('...');
        // }

        // Option 3. You can render some custom template to display a proper dashboard with widgets, etc.
        // (tip: it's easier if your template extends from @EasyAdmin/page/content.html.twig)
        //
        // return $this->render('some/path/my-dashboard.html.twig');
    }
    //1.Creer un constructeur
    private RequestStack $rs;
    private string $current_role;

    public function __construct(RequestStack $requestStack, Security $security)
    {
        $this->rs = $requestStack;
        $first_role = $security->getUser()->getRoles()[0];
        if($this->rs->getSession()->get('_role')==null)
            $this->rs->getSession()->set('_role', $first_role);
  
        $this->current_role = $this->rs->getSession()->get('_role');
    }
 

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('EvalWebV2');
    }

    public function configureMenuItems(): iterable
    {
        //POUR TOUT LE MONDE
        yield MenuItem::linkToDashboard('Dashboard', 'fa fa-home');
        yield MenuItem::linkToCrud('Etudiant', 'fas fa-list', Student::class);
        yield MenuItem::linkToCrud('Tp', 'fas fa-list', Tp::class);
        yield MenuItem::linkToCrud('UE', 'fas fa-list', UE::class);
        yield MenuItem::linkToCrud('Resultat', 'fas fa-list', Result::class);

        //POUR ADMIN
        if ( $this->current_role == 'ROLE_ADMIN')
        {  
            yield MenuItem::linkToCrud('User', 'fas fa-list', User::class);
        }


    }

    public function configureUserMenu(UserInterface $user): UserMenu
    {
        return parent::configureUserMenu($user)
            ->setName($user->getUserIdentifier())
            ->setGravatarEmail($user->getEmail())
         // ->setAvatarUrl('https://www.clipartmax.com/png/full/405-4050774_avatar-icon-flat-icon-shop-download-free-icons-for-avatar-icon-flat.png')
            ->displayUserAvatar(true);
    }

    public function configureAssets(): Assets
    {
        return Assets::new()->addCssFile('build/css/admin.css');
    }
}
