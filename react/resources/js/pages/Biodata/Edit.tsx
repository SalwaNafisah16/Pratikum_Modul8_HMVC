import { useState } from 'react';
import { router, usePage } from '@inertiajs/react';

export default function Edit() {
    const { biodata } = usePage().props as any;

    const [form, setForm] = useState({
        id: biodata.id,
        nama: biodata.nama,
        tempat_lahir: biodata.tempat_lahir,
        tanggal_lahir: biodata.tanggal_lahir,
    });

    const handleSubmit = (e: any) => {
        e.preventDefault();
        router.put(`/biodata/${biodata.id}`, form);
    };

    return (
        <div className="container mt-4">
            <h2>Edit Biodata</h2>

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

                <button className="btn btn-success">Update</button>
            </form>
        </div>
    );
}
