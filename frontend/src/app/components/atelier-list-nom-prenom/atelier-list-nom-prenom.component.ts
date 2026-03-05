import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterLink } from '@angular/router';
import { AtelierService } from '../../services/atelier.service';
import { Atelier } from '../../models/atelier.model';

// IMPORTANT: remplacez "NomPrenom" par VOTRE NomPrenom si demandé par votre prof.
@Component({
  selector: 'app-atelier-list-nom-prenom',
  standalone: true,
  imports: [CommonModule, RouterLink],
  templateUrl: './atelier-list-nom-prenom.component.html',
  styleUrl: './atelier-list-nom-prenom.component.css'
})
export class AtelierListNomPrenomComponent implements OnInit {
  ateliers: Atelier[] = [];
  loading = true;
  error = '';

  constructor(private atelierService: AtelierService) {}

  ngOnInit(): void {
    this.loadAteliers();
  }

  loadAteliers(): void {
    this.loading = true;
    this.error = '';
    this.atelierService.getAll().subscribe({
      next: (data) => {
        this.ateliers = data;
        this.loading = false;
      },
      error: (err) => {
        const msg = err.error?.message ?? (typeof err.error === 'string' ? err.error : null);
        this.error =
          msg ||
          'Impossible de charger les ateliers. Vérifiez XAMPP (Apache + MySQL) et exécutez http://localhost/angular-crud-api/install.php';
        this.loading = false;
      }
    });
  }

  delete(id: number, nom: string): void {
    if (confirm(`Supprimer l'atelier "${nom}" ?`)) {
      this.atelierService.delete(id).subscribe({
        next: () => this.loadAteliers(),
        error: (err) => {
          const msg = err.error?.message ?? (typeof err.error === 'string' ? err.error : null);
          this.error = msg || 'Erreur lors de la suppression.';
        }
      });
    }
  }
}

