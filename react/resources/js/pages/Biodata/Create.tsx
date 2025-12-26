import { useState } from 'react';
import { router } from '@inertiajs/react';

export default function Create() {
    const [form, setForm] = useState({
        nama: '',
        tempat_lahir: '',
        tanggal_lahir: '',
    });

    const handleSubmit = (e: any) => {
        e.preventDefault();
        router.post('/biodata', form);
    };

    return (
        <div className="container mt-4">
            <h2>Tambah Biodata</h2>

            <form onSubmit={handleSubmit}>
                <div className="mb-3">
                    <label>Nama</label>
                    <input
                        className="form-control"
                        value={form.nama}
                        onChange={(e) =>
                            setForm({ ...form, nama: e.target.value })
                        }
                        required
                    />
                </div>

                <div className="mb-3">
                    <label>Tempat Lahir</label>
                    <input
                        className="form-control"
                        value={form.tempat_lahir}
                        onChange={(e) =>
                            setForm({
                                ...form,
                                tempat_lahir: e.target.value,
                            })
                        }
                        required
                    />
                </div>

                <div className="mb-3">
                    <label>Tanggal Lahir</label>
                    <input
                        type="date"
                        className="form-control"
                        value={form.tanggal_lahir}
                        onChange={(e) =>
                            setForm({
                                ...form,
                                tanggal_lahir: e.target.value,
                            })
                        }
                        required
                    />
                </div>

                <button className="btn btn-primary">Simpan</button>
            </form>
        </div>
    );
}
