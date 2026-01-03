package com.example.my_book.ui.books

import android.content.Intent
import android.os.Bundle
import android.widget.Toast
import androidx.appcompat.app.AppCompatActivity
import androidx.lifecycle.lifecycleScope
import coil.load
import com.example.my_book.data.api.Network
import com.example.my_book.data.repository.BookRepository
import com.example.my_book.databinding.ActivityBookDetailBinding
import com.example.my_book.vm.BooksViewModel
import kotlinx.coroutines.launch
import com.example.my_book.util.ImageHelper

class BookDetailActivity : AppCompatActivity() {

    private lateinit var binding: ActivityBookDetailBinding
    private lateinit var vm: BooksViewModel
    private var bookId: Int = -1

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        binding = ActivityBookDetailBinding.inflate(layoutInflater)
        setContentView(binding.root)
        
        binding.toolbar.setNavigationOnClickListener {
            finish()
        }

        vm = BooksViewModel(BookRepository(Network.api, this))
        bookId = intent.getIntExtra("book_id", -1)

        loadDetail()

        binding.btnEdit.setOnClickListener {
            startActivity(Intent(this, AddEditBookActivity::class.java).putExtra("book_id", bookId))
        }

        binding.btnDelete.setOnClickListener {
            vm.deleteBook(bookId) { ok, msg ->
                if (ok) finish()
                else Toast.makeText(this, msg, Toast.LENGTH_SHORT).show()
            }
        }
    }

    private fun loadDetail() = lifecycleScope.launch {
        val r = vm.getBook(bookId)

        if (r.isSuccess) {
            val bk = r.getOrNull()!!
            binding.tvTitle.text = bk.title
            binding.tvAuthor.text = bk.author
            binding.tvStock.text = "Stock: ${bk.stock}"
            binding.tvDescription.text = bk.description
            binding.ivImage.load(ImageHelper.imageUrl(bk.image))
        } else {
            Toast.makeText(this@BookDetailActivity, "Failed load detail", Toast.LENGTH_SHORT).show()
        }
    }
}
