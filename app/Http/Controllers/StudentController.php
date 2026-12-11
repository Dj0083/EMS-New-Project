<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $studentsData = Student::orderBy('Competitor_no', 'ASC')->paginate(50);
        return view('pages.Competitors.student_list', ['students' => $studentsData]);
    }

    public function fetchAll()
    {
        $students = Student::all();
        $output = '';
        if ($students->isNotEmpty()) {
            $output .= '<table class="table table-striped align-middle">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Id</th>
                    <th>Name</th>
                    <th>Year</th>
                    <th>School</th>
                    <th>Incharge</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>';

            foreach ($students as $key => $stu) {
                $output .= '<tr>
                    <td>' . ++$key . '</td>
                    <td>' . $stu->Competitor_no . '</td>
                    <td>' . $stu->Name . '</td>
                    <td>' . $stu->Year . '</td>
                    <td>' . $stu->School . '</td>
                    <td>' . $stu->Incharge . '</td>
                    <td>
                      <a href="#" id="' . $stu->id . '" class="btn btn-primary btn-sm mx-1 editIcon"
                        data-bs-toggle="modal" data-bs-target="#editCompetitorModel"><i class="bx bx-edit"></i></a>
                      <a href="#" id="' . $stu->id . '" class="btn btn-danger btn-sm mx-1 deleteIcon"><i class="bx bxs-trash"></i></a>
                    </td>
                  </tr>';
            }

            $output .= '</tbody></table>';
            echo $output;
        } else {
            echo '<h4 class="text-center text-secondary my-5">No records in the database!</h4>';
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    // Make sure this is at the top

    public function store(Request $request)
    {
        $value = $request->com_id;
        $year = $request->com_year;

        // check if Competitor_no already exists in the database
        $existingData = Student::where('Competitor_no', $value)
            ->where('Year', $year)
            ->first();

        if ($existingData) {
            return response()->json([
                'success' => false,
                'message' => $value . ' already exists in the database',
                'title'   => 'Found Duplicate',
                'type'    => 'info'
            ]);
        }

        // Calculate average here
        $average = ($request->com_attempt_1 + $request->com_attempt_2) / 2;

        $data = [
            'Competitor_no'      => $request->com_id,
            'Name'               => $request->com_name,
            'School'             => $request->com_school,
            'Incharge'           => $request->com_incharge,
            'Attempt_1'          => $request->com_attempt_1,
            'Attempt_2'          => $request->com_attempt_2,
            'Average'            => $average, // use backend value
            'Email'              => $request->com_email,
            'Contact'            => $request->com_contact,
            'Year'               => $request->com_year,
            'certificate_status' => $request->certificate_status,
        ];

        Student::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Student added successfully',
            'title'   => 'Saved!',
            'type'    => 'success'
        ]);
    }


    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request)
    {
        $student = Student::findOrFail($request->id);
        return response()->json($student);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $student = Student::findOrFail($request->input('com_id'));
        $validated = $request->validate([
            'edit_competitor_name' => 'required|string|max:255',
            'edit_competitor_school' => 'required|string|max:255',
            'edit_competitor_incharge' => 'nullable|string|max:255',
            'edit_competitor_attempt_1' => 'required|numeric|min:0',
            'edit_competitor_attempt_2' => 'required|numeric|min:0',
            'edit_competitor_year' => 'required|integer|min:2025',
        ]);

        $duplicate = Student::where('Competitor_no', $student->Competitor_no)
            ->where('Year', $validated['edit_competitor_year'])
            ->where('id', '!=', $student->id)
            ->exists();

        if ($duplicate) {
            return response()->json([
                'success' => false,
                'message' => 'This competitor ID is already used for that year.',
                'title'   => 'Duplicate Found',
                'type'    => 'info'
            ], 409);
        }

        $attempt1 = (float) $validated['edit_competitor_attempt_1'];
        $attempt2 = (float) $validated['edit_competitor_attempt_2'];

        $student->update([
            'Name' => $validated['edit_competitor_name'],
            'School' => $validated['edit_competitor_school'],
            'Incharge' => $validated['edit_competitor_incharge'] ?? null,
            'Attempt_1' => $attempt1,
            'Attempt_2' => $attempt2,
            'Average' => ($attempt1 + $attempt2) / 2,
            'Year' => $validated['edit_competitor_year'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Competitor updated successfully',
            'title'   => 'Updated!',
            'type'    => 'success'
        ]);
    }



    /**
     * Remove the specified resource from storage.
     */
    public function delete(Request $request)
    {
        Student::destroy($request->id);
        return response()->json(['success' => true]);
    }


    public function getStudent()
    {
        $student = Student::select('*')->get();
        return response()->json($student);
    }
}
