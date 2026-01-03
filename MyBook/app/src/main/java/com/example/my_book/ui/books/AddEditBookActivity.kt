package com.example.my_book.ui.books

import android.os.Bundle
import android.widget.Toast
import androidx.activity.result.contract.ActivityResultContracts
import androidx.appcompat.app.AppCompatActivity
import androidx.lifecycle.lifecycleScope
import coil.load
import com.example.my_book.data.api.Network
import com.example.my_book.data.repository.BookRepository
import com.example.my_book.databinding.ActivityAddEditBookBinding
import com.example.my_book.util.ImageHelper
import com.example.my_book.util.uriToFile
import com.example.my_book.vm.BooksViewModel
import kotlinx.coroutines.launch
import java.io.File

class AddEditBookActivity : AppCompatActivity() {

    private lateinit var binding: ActivityAddEditBookBinding
    private lateinit var vm: BooksViewModel

    private var pickedFile: File? = null
    private var bookId: Int = -1
    private var isImageChanged = false

    private val pickImage =
        registerForActivityResult(ActivityResultContracts.GetContent()) { uri ->
            uri?.let {
                binding.ivPreview.load(it)
                pickedFile = uriToFile(this, it)
                isImageChanged = true
            }
        }

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        binding = ActivityAddEditBookBinding.inflate(layoutInflater)
        setContentView(binding.root)

        binding.toolbar.setNavigationOnClickListener {
            finish()
        }


        vm = BooksViewModel(BookRepository(Network.api, this))

        bookId = intent.getIntExtra("book_id", -1)
        if (bookId != -1) loadBook()

        binding.btnPickImage.setOnClickListener {
            pickImage.launch("image/*")
        }

        binding.btnSave.setOnClickListener {
            saveBook()
        }
    }

    private fun loadBook() = lifecycleScope.launch {
        val result = vm.getBook(bookId)

        if (result.isSuccess) {
            val bk = result.getOrNull()!!
            binding.etTitle.setText(bk.title)
            binding.etAuthor.setText(bk.author)
            binding.etDescription.setText(bk.description)
            binding.etStock.setText(bk.stock.toString())
            binding.ivPreview.load(ImageHelper.imageUrl(bk.image))
        } else {
            Toast.makeText(
                this@AddEditBookActivity,
                "Failed to load book",
                Toast.LENGTH_SHORT
            ).show()
        }
    }

    private fun saveBook() {
        val title = binding.etTitle.text.toString()
        val author = binding.etAuthor.text.toString()
        val desc = binding.etDescription.text.toString()
        val stock = binding.etStock.text.toString().toIntOrNull() ?: 0

        if (title.isBlank() || author.isBlank()) {
            Toast.makeText(
                this,
                "Title & Author required",
                Toast.LENGTH_SHORT
            ).show()
            return
        }

        if (bookId == -1) {
            vm.createBook(title, author, desc, stock, pickedFile) { ok, msg ->
                if (ok) {
                    finish()
                } else {
                    Toast.makeText(
                        this,
                        msg ?: "Failed to create book",
                        Toast.LENGTH_SHORT
                    ).show()
                }
            }
        } else {
            vm.updateBook(
                bookId,
                title,
                author,
                desc,
                stock,
                if (isImageChanged) pickedFile else null
            ) { ok, msg ->
                if (ok) {
                    finish()
                } else {
                    Toast.makeText(
                        this,
                        msg ?: "Failed to update book",
                        Toast.LENGTH_SHORT
                    ).show()
                }
            }
        }
    }
}
