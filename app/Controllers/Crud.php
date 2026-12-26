<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;

// Iisang list + form para sa sports, teams at matches
abstract class Crud extends BaseController
{
    protected string $table;
    protected string $title;

    /** [field => [label, type, options]] */
    abstract protected function fields(): array;

    abstract protected function rows(): array;

    /** Ibalik ang error message, o null kung okay. Puwedeng baguhin ang $data. */
    abstract protected function check(array &$data, ?object $old): ?string;

    public function index($id = null)
    {
        return view('admin/crud', [
            'title'  => $this->title,
            'path'   => 'admin/' . $this->table,
            'fields' => $this->fields(),
            'rows'   => $this->rows(),
            'row'    => $id ? (array) $this->find($id) : [],
            'id'     => $id,
        ]);
    }

    public function save($id = null)
    {
        $old  = $id ? $this->find($id) : null;
        $data = [];
        foreach ($this->fields() as $name => [$label, $type, $options]) {
            $value = $this->request->getPost($name);
            $value = is_string($value) ? trim($value) : '';
            if ($value === '' || mb_strlen($value) > 100 || ($type === 'select' && ! isset($options[$value]))) {
                return redirect()->back()->withInput()->with('error', "Ayusin ang field na $label.");
            }
            $data[$name] = $value;
        }
        $error = $this->locked($data) || ($old && $this->locked((array) $old))
            ? 'This is now an official, cannot be changed.'
            : $this->check($data, $old);
        if ($error) {
            return redirect()->back()->withInput()->with('error', $error);
        }

        $builder = db_connect()->table($this->table);
        $id ? $builder->where('id', $id)->update($data) : $builder->insert($data);

        return redirect()->to(site_url('admin/' . $this->table))->with('message', 'Saved.');
    }

    public function delete($id)
    {
        if ($this->locked((array) $this->find($id))) {
            return redirect()->to(site_url('admin/' . $this->table))->with('error', 'This is now an official, cannot be deleted.');
        }
        db_connect()->table($this->table)->where('id', $id)->delete();

        return redirect()->to(site_url('admin/' . $this->table))->with('message', 'Deleted.');
    }

    // May event_id ang sports; sport_id naman ang teams at matches
    private function locked(array $data): bool
    {
        $builder = db_connect()->table('events e')->where('e.finalized_at !=', null);
        if (isset($data['event_id'])) {
            $builder->where('e.id', $data['event_id']);
        } else {
            $builder->join('sports s', 's.event_id = e.id')->where('s.id', $data['sport_id']);
        }

        return $builder->countAllResults() > 0;
    }

    protected function find($id): object
    {
        return db_connect()->table($this->table)->where('id', $id)->get()->getRow()
            ?? throw PageNotFoundException::forPageNotFound();
    }

    protected function options(string $table): array
    {
        return array_column(db_connect()->table($table)->orderBy('name')->get()->getResultArray(), 'name', 'id');
    }

    protected function exists(string $table, array $where, ?object $old = null): bool
    {
        $builder = db_connect()->table($table)->where($where);
        if ($old) {
            $builder->where('id !=', $old->id);
        }

        return $builder->countAllResults() > 0;
    }
}
