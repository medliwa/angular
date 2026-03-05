import { Routes } from '@angular/router';

export const routes: Routes = [
  {
    path: '',
    loadComponent: () =>
      import('./components/atelier-list-nom-prenom/atelier-list-nom-prenom.component').then(
        (m) => m.AtelierListNomPrenomComponent
      )
  },
  {
    path: 'ateliers/nouveau',
    loadComponent: () =>
      import('./components/atelier-form-nom-prenom/atelier-form-nom-prenom.component').then(
        (m) => m.AtelierFormNomPrenomComponent
      )
  },
  {
    path: 'ateliers/edit/:id',
    loadComponent: () =>
      import('./components/atelier-form-nom-prenom/atelier-form-nom-prenom.component').then(
        (m) => m.AtelierFormNomPrenomComponent
      )
  },
  { path: '**', redirectTo: '' }
];
