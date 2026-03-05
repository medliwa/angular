import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable } from 'rxjs';
import { Atelier } from '../models/atelier.model';

const API_URL = 'http://localhost/angular-crud-api';

@Injectable({ providedIn: 'root' })
export class AtelierService {
  constructor(private http: HttpClient) {}

  getAll(): Observable<Atelier[]> {
    return this.http.get<Atelier[]>(`${API_URL}/api/ateliers.php`);
  }

  getById(id: number): Observable<Atelier> {
    return this.http.get<Atelier>(`${API_URL}/api/ateliers.php?id=${id}`);
  }

  create(atelier: Atelier): Observable<Atelier> {
    return this.http.post<Atelier>(`${API_URL}/api/ateliers.php`, atelier);
  }

  update(id: number, atelier: Atelier): Observable<Atelier> {
    return this.http.put<Atelier>(`${API_URL}/api/ateliers.php?id=${id}`, atelier);
  }

  delete(id: number): Observable<void> {
    return this.http.delete<void>(`${API_URL}/api/ateliers.php?id=${id}`);
  }
}

