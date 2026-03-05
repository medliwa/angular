import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { FormBuilder, FormGroup, ReactiveFormsModule, Validators } from '@angular/forms';
import { ActivatedRoute, Router, RouterLink } from '@angular/router';
import { AtelierService } from '../../services/atelier.service';
import { Atelier } from '../../models/atelier.model';

// IMPORTANT: remplacez "NomPrenom" par VOTRE NomPrenom si demandé par votre prof.
@Component({
  selector: 'app-atelier-form-nom-prenom',
  standalone: true,
  imports: [CommonModule, ReactiveFormsModule, RouterLink],
  templateUrl: './atelier-form-nom-prenom.component.html',
  styleUrl: './atelier-form-nom-prenom.component.css'
})
export class AtelierFormNomPrenomComponent implements OnInit {
  form: FormGroup;
  isEdit = false;
  id?: number;
  loading = false;
  error = '';

  constructor(
    private fb: FormBuilder,
    private atelierService: AtelierService,
    private router: Router,
    private route: ActivatedRoute
  ) {
    this.form = this.fb.group({
      nom: ['', [Validators.required, Validators.minLength(5)]],
      emailformateur: ['', [Validators.required, Validators.email]],
      nbrparticipant: [16, [Validators.required, Validators.min(16)]],
      status: [true]
    });
  }

  ngOnInit(): void {
    const idParam = this.route.snapshot.paramMap.get('id');
    if (idParam) {
      this.isEdit = true;
      this.id = +idParam;
      this.atelierService.getById(this.id).subscribe({
        next: (a) =>
          this.form.patchValue({
            ...a,
            status: !!a.status
          }),
        error: (err) => {
          const msg = err.error?.message ?? (typeof err.error === 'string' ? err.error : null);
          this.error = msg || 'Atelier introuvable.';
        }
      });
    }
  }

  onSubmit(): void {
    if (this.form.invalid) {
      this.form.markAllAsTouched();
      return;
    }

    this.loading = true;
    this.error = '';

    const atelier: Atelier = this.form.value;
    const req = this.isEdit && this.id ? this.atelierService.update(this.id, atelier) : this.atelierService.create(atelier);

    req.subscribe({
      next: () => this.router.navigate(['/']),
      error: (err) => {
        const msg = err.error?.message ?? (typeof err.error === 'string' ? err.error : null);
        this.error =
          msg ||
          err.message ||
          "Erreur lors de l'enregistrement. Vérifiez XAMPP (Apache + MySQL) et exécutez http://localhost/angular-crud-api/install.php";
        this.loading = false;
      },
      complete: () => {
        this.loading = false;
      }
    });
  }
}

