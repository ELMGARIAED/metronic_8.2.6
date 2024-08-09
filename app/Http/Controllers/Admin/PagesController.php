<?php

namespace App\Http\Controllers\Admin;


use App\Http\Requests\Admin\UpdatePageRequest;
use App\Models\Page;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\View\View;

class PagesController extends Controller
{
    /**
     * Show the form for editing the specified resource.
     *
     * @return Factory|View
     */
    public function edit($id)
    {
        $data = Page::query()->findOrFail($id);
        return view('admin.pages.settings.Pages.edit', ['data' => $data]);

    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdatePageRequest $request
     * @return array
     */
    public function update(UpdatePageRequest $request)
    {
        $data = $request->all();
        Page::query()->findOrFail($request->get('id'))->update($data);
        return ["result" => "ok", "message" => admin("Edit Operation Successfully")];
    }

}
